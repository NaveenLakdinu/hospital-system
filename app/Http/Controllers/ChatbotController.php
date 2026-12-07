<?php

namespace App\Http\Controllers;

use App\Models\ClinicSetting;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    public function ask(Request $request)
    {
        if (ClinicSetting::getValue('allow_ai_chatbot', '1') === '0') {
            return response()->json(['reply' => 'AI සේවාව දැනට ලබාගත නොහැක.'], 403);
        }

        $userMessage = $request->input('message')
            ?? $request->input('prompt')
            ?? $request->input('question')
            ?? $request->input('query');

        if (! is_string($userMessage) || trim($userMessage) === '' || mb_strlen($userMessage) > 4000) {
            $msg = 'කරුණාකර ඔබගේ පණිවිඩය ඇතුළත් කරන්න.';
            return response()->json([
                'reply' => $msg,
                'response' => $msg,
                'answer' => $msg,
                'message' => $msg,
            ], 422);
        }

        $apiKey = trim((string) config('services.openai.key'));
        $model = trim((string) config('services.openai.model'));
        $unavailable = 'AI assistant is temporarily unavailable. Please try again.';

        if ($apiKey === '' || $model === '') {
            Log::warning('OpenAI chatbot configuration is incomplete.');

            return $this->reply($unavailable, 500);
        }

        $historyKey = 'chatbot.history.'.$request->user()->getAuthIdentifier();
        $history = $request->session()->get($historyKey, []);
        $userTurn = ['role' => 'user', 'content' => $userMessage];

        try {
            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->connectTimeout(5)
                ->timeout(30)
                ->post('https://api.openai.com/v1/responses', [
                    'model' => $model,
                    'instructions' => 'You are the MediCare24 AI Health Assistant. Answer in the user’s language, including Sinhala or English. Provide general health information and encourage appropriate professional medical care. Do not diagnose, prescribe, replace a clinician, or claim access to medical records. Explain how to find doctors, book appointments, and access MediCare24 lab services without inventing details. Do not ask for identifying details. For possible emergencies, advise seeking urgent local medical help.',
                    'input' => $history === [] ? $userMessage : [...$history, $userTurn],
                    'store' => false,
                ]);
        } catch (ConnectionException) {
            Log::error('OpenAI chatbot request timed out or could not connect.');

            return $this->reply($unavailable, 500);
        }

        if (! $response->successful()) {
            $providerCode = $response->json('error.code');
            $knownCodes = ['insufficient_quota', 'rate_limit_exceeded', 'invalid_api_key', 'model_not_found', 'billing_hard_limit_reached'];

            Log::error('OpenAI chatbot request failed.', [
                'status' => $response->status(),
                'provider_code' => in_array($providerCode, $knownCodes, true) ? $providerCode : 'unknown',
            ]);

            return $this->reply($unavailable, 500);
        }

        $parts = [];
        foreach ((array) $response->json('output') as $item) {
            if (data_get($item, 'type') !== 'message' || data_get($item, 'role') !== 'assistant') {
                continue;
            }

            foreach ((array) data_get($item, 'content') as $part) {
                $value = data_get($part, 'text');
                if (data_get($part, 'type') === 'output_text' && is_string($value) && trim($value) !== '') {
                    $parts[] = $value;
                }
            }
        }

        if ($response->json('status') !== 'completed' || $parts === []) {
            Log::warning('OpenAI chatbot returned no usable completed response.');

            return $this->reply($unavailable, 500);
        }

        $reply = implode("\n", $parts);
        $assistantTurn = ['role' => 'assistant', 'content' => mb_substr($reply, 0, 4000)];
        $request->session()->put($historyKey, array_slice([...$history, $userTurn, $assistantTurn], -6));

        return $this->reply($reply);
    }

    private function reply(string $text, int $status = 200): JsonResponse
    {
        return response()->json(array_fill_keys(['reply', 'response', 'answer', 'message'], $text), $status);
    }
}
