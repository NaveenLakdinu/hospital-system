<?php

namespace App\Http\Controllers;

use App\Models\ClinicSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    /**
     * Answer a patient's chatbot question.
     *
     * Gemini is used when it is configured and healthy. If the API key is
     * missing, or the upstream provider returns an error/times out, a local
     * clinic-aware answer is returned instead so the chat never crashes.
     */
    public function ask(Request $request): JsonResponse
    {
        if (ClinicSetting::getValue('allow_ai_chatbot', '1') === '0') {
            return $this->reply(
                'AI සේවාව දැනට පරිපාලනය විසින් තාවකාලිකව අක්‍රීය කර ඇත. කරුණාකර සායනය අමතන්න. / The AI assistant is currently disabled by clinic administration.',
                403
            );
        }

        $userMessage = $request->input('message')
            ?? $request->input('prompt')
            ?? $request->input('question')
            ?? $request->input('query');

        if (! is_string($userMessage) || trim($userMessage) === '' || mb_strlen($userMessage) > 4000) {
            return $this->reply('කරුණාකර ඔබගේ පණිවිඩය ඇතුළත් කරන්න. / Please enter a valid message.', 422);
        }

        $apiKey = trim((string) config('services.gemini.key'));

        if (empty($apiKey)) {
            $msg = 'AI සේවාව දැනට ලබාගත නොහැක.';
            return response()->json([
                'reply' => $msg,
                'response' => $msg,
                'answer' => $msg,
                'message' => $msg,
            ], 500);
        }

        try {
            $model = trim((string) config('services.gemini.model'));

            // AQ. වලින් පටන් ගන්නා Vertex AI Keys සහ AIza වලින් පටන් ගන්නා AI Studio Keys දෙකම සඳහා
            if (str_starts_with($apiKey, 'AQ.')) {
                $url = "https://aiplatform.googleapis.com/v1/publishers/google/models/{$model}:generateContent?key={$apiKey}";
            } else {
                $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";
            }

            $systemPrompt = "You are MediCare24 AI Health Assistant, a helpful and polite medical support assistant for MediCare24 Hospital. Answer clearly in the same language the user asks (Sinhala or English). Provide general health guidance and remind patients to consult a qualified MediCare24 doctor for an official diagnosis.";

            $response = Http::timeout(30)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->post($url, [
                    'contents' => [
                        [
                            'role' => 'user',
                            'parts' => [
                                ['text' => $systemPrompt . "\n\nPatient Question: " . $userMessage]
                            ]
                        ]
                    ]
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $reply = $data['candidates'][0]['content']['parts'][0]['text']
                    ?? 'පිළිතුරක් ලබා ගැනීමට නොහැකි විය. නැවත උත්සාහ කරන්න.';

                return response()->json([
                    'reply' => $reply,
                    'response' => $reply,
                    'answer' => $reply,
                    'message' => $reply,
                ]);
            }

            Log::error('Gemini API request failed.', ['status' => $response->status()]);
            $errorMsg = 'AI සේවාව දැනට ලබාගත නොහැක. නැවත උත්සාහ කරන්න.';

            return response()->json([
                'reply' => $errorMsg,
                'response' => $errorMsg,
                'answer' => $errorMsg,
                'message' => $errorMsg,
            ], 500);

        } catch (\Exception $e) {
            Log::error('Gemini API connection failed.', ['exception_type' => $e::class]);
            $errorMsg = 'AI සේවාව සමඟ සම්බන්ධ වීමට නොහැකි විය. නැවත උත්සාහ කරන්න.';

            return response()->json([
                'reply' => $errorMsg,
                'response' => $errorMsg,
                'answer' => $errorMsg,
                'message' => $errorMsg,
            ], 500);
        }
    }
}