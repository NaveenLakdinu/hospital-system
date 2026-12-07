<?php

namespace Tests\Feature;

use App\Models\ClinicSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class OpenAiChatbotTest extends TestCase
{
    use RefreshDatabase;

    private const ENDPOINT = 'https://api.openai.com/v1/responses';

    private const UNAVAILABLE = 'AI assistant is temporarily unavailable. Please try again.';

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.openai.key' => 'synthetic-test-key', 'services.openai.model' => 'test-model']);
        Http::preventStrayRequests();
        $this->actingAs(User::factory()->create());
    }

    public function test_chatbot_sends_only_the_message_and_returns_text_in_the_existing_contract(): void
    {
        $text = '<img src=x onerror=alert(1)>';
        $message = 'What is a routine checkup?';
        Http::fake([self::ENDPOINT => Http::response([
            'id' => 'internal-response-id',
            'status' => 'completed',
            'output' => [
                ['type' => 'reasoning'],
                ['type' => 'message', 'role' => 'assistant', 'content' => [
                    ['type' => 'output_text', 'text' => $text],
                    ['type' => 'output_text', 'text' => 'Second text block.'],
                ]],
            ],
        ])]);

        $this->postJson(route('chatbot.ask'), ['message' => $message, 'patient_id' => 'private-test-data'])
            ->assertOk()
            ->assertExactJson(array_fill_keys(['reply', 'response', 'answer', 'message'], "$text\nSecond text block."))
            ->assertDontSee('synthetic-test-key')
            ->assertDontSee('internal-response-id');

        Http::assertSent(fn (Request $request) => $request->url() === self::ENDPOINT
            && $request->hasHeader('Authorization', 'Bearer synthetic-test-key')
            && $request['model'] === 'test-model'
            && $request['input'] === $message
            && $request['store'] === false
            && ! str_contains($request->body(), 'private-test-data'));
        Http::assertSentCount(1);
    }

    public function test_follow_up_uses_recent_successful_turns_only_and_keeps_users_separate(): void
    {
        $answer = [
            'status' => 'completed',
            'output' => [[
                'type' => 'message', 'role' => 'assistant',
                'content' => [['type' => 'output_text', 'text' => 'A general response.']],
            ]],
        ];
        Http::fake([self::ENDPOINT => Http::sequence()
            ->push($answer)->push([], 429)->push($answer)->push($answer)->push($answer)->push($answer)]);

        $this->postJson(route('chatbot.ask'), ['message' => 'First question'])->assertOk();
        $this->postJson(route('chatbot.ask'), ['message' => 'Failed question'])->assertServerError();
        $this->postJson(route('chatbot.ask'), ['message' => 'Follow-up', 'history' => ['Untrusted context']])->assertOk();

        $requests = Http::recorded()->pluck(0);
        $this->assertSame([
            ['role' => 'user', 'content' => 'First question'],
            ['role' => 'assistant', 'content' => 'A general response.'],
            ['role' => 'user', 'content' => 'Follow-up'],
        ], $requests[2]['input']);

        $this->postJson(route('chatbot.ask'), ['message' => 'Third question'])->assertOk();
        $this->postJson(route('chatbot.ask'), ['message' => 'Fourth question'])->assertOk();
        $stored = session('chatbot.history.'.auth()->id());
        $this->assertCount(6, $stored);
        $this->assertSame('Follow-up', $stored[0]['content']);

        $this->actingAs(User::factory()->create())
            ->postJson(route('chatbot.ask'), ['message' => 'Another user'])->assertOk();
        $this->assertSame('Another user', Http::recorded()->last()[0]['input']);
    }

    public function test_rejects_invalid_input_and_empty_or_invalid_json_from_provider(): void
    {
        Http::fake([self::ENDPOINT => Http::sequence()
            ->push('not JSON', 200)
            ->push(['status' => 'completed', 'output' => []])]);

        foreach ([null, [], '   ', str_repeat('a', 4001)] as $message) {
            $this->postJson(route('chatbot.ask'), ['message' => $message])->assertUnprocessable();
        }
        Http::assertNothingSent();

        for ($i = 0; $i < 2; $i++) {
            $this->postJson(route('chatbot.ask'), ['message' => 'Hello'])->assertServerError()
                ->assertJsonPath('reply', self::UNAVAILABLE);
        }
    }

    public function test_missing_key_or_model_and_disabled_chatbot_send_no_request(): void
    {
        Http::fake();

        config(['services.openai.key' => null]);
        $this->postJson(route('chatbot.ask'), ['message' => 'Hello'])->assertServerError()
            ->assertJsonPath('reply', self::UNAVAILABLE);

        config(['services.openai.key' => 'synthetic-test-key', 'services.openai.model' => null]);
        $this->postJson(route('chatbot.ask'), ['message' => 'Hello'])->assertServerError()
            ->assertJsonPath('reply', self::UNAVAILABLE);

        config(['services.openai.model' => 'test-model']);
        ClinicSetting::setValue('allow_ai_chatbot', '0', 'rules');
        $this->postJson(route('chatbot.ask'), ['message' => 'Hello'])->assertForbidden();
        Http::assertNothingSent();
    }

    public function test_connection_failure_and_bad_response_are_safe(): void
    {
        Http::fake([self::ENDPOINT => Http::sequence()
            ->push(['error' => ['message' => 'private-provider-detail synthetic-test-key']], 401)
            ->push(['error' => ['message' => 'private-provider-detail']], 429)
            ->push(['error' => ['message' => 'private-provider-detail']], 503)
            ->push(['status' => 'completed', 'output' => ['malformed']])]);

        for ($i = 0; $i < 4; $i++) {
            $this->postJson(route('chatbot.ask'), ['message' => 'Hello'])->assertServerError()
                ->assertJsonPath('reply', self::UNAVAILABLE)
                ->assertDontSee('private-provider-detail')
                ->assertDontSee('synthetic-test-key');
        }
    }

    public function test_quota_failure_logs_only_the_safe_provider_code(): void
    {
        Log::spy();
        Http::fake([self::ENDPOINT => Http::response([
            'error' => ['code' => 'insufficient_quota', 'message' => 'Private provider message'],
        ], 429)]);

        $this->postJson(route('chatbot.ask'), ['message' => 'Hello'])
            ->assertServerError()
            ->assertJsonPath('reply', self::UNAVAILABLE)
            ->assertDontSee('Private provider message');

        Log::shouldHaveReceived('error')->once()->with('OpenAI chatbot request failed.', [
            'status' => 429, 'provider_code' => 'insufficient_quota',
        ]);
    }

    public function test_timeout_keeps_transport_details_private(): void
    {
        Http::fake([self::ENDPOINT => Http::failedConnection('Synthetic timeout with private details')]);

        $this->postJson(route('chatbot.ask'), ['message' => 'Hello'])
            ->assertServerError()
            ->assertJsonPath('reply', self::UNAVAILABLE)
            ->assertDontSee('private details');
    }
}
