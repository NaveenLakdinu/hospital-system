<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    public function ask(Request $request)
    {
        // Extract user message from incoming request
        $userMessage = $request->input('message')
            ?? $request->input('prompt')
            ?? $request->input('question')
            ?? $request->input('query');

        if (empty(trim((string) $userMessage))) {
            $msg = 'කරුණාකර ඔබගේ පණිවිඩය ඇතුළත් කරන්න.';
            return response()->json([
                'reply' => $msg,
                'response' => $msg,
                'answer' => $msg,
                'message' => $msg,
            ], 422);
        }

        // Load Grok API key from .env
        $apiKey = trim((string) env('GROK_API_KEY'));

        if (empty($apiKey)) {
            $msg = '.env ගොනුවේ GROK_API_KEY ඇතුළත් කර නොමැත.';
            return response()->json([
                'reply' => $msg,
                'response' => $msg,
                'answer' => $msg,
                'message' => $msg,
            ], 500);
        }

        try {
            $model = trim((string) env('GROK_MODEL', 'grok-3-mini'));
            $url = 'https://api.x.ai/v1/chat/completions';

            $systemPrompt = "You are MediCare24 AI Health Assistant, a helpful and polite medical support assistant for MediCare24 Hospital. Answer clearly in the same language the user asks (Sinhala or English). Provide general health guidance only, never prescribe medications, and remind patients to consult a qualified MediCare24 doctor for an official diagnosis.";

            // Send chat completion request to xAI (Grok) API
            $response = Http::withoutVerifying()
                ->timeout(30)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json',
                ])
                ->post($url, [
                    'model' => $model,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => $systemPrompt,
                        ],
                        [
                            'role' => 'user',
                            'content' => $userMessage,
                        ],
                    ],
                    'temperature' => 0.7,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $reply = $data['choices'][0]['message']['content']
                    ?? 'පිළිතුරක් ලබා ගැනීමට නොහැකි විය. නැවත උත්සාහ කරන්න.';

                return response()->json([
                    'reply' => $reply,
                    'response' => $reply,
                    'answer' => $reply,
                    'message' => $reply,
                ]);
            }

            // Log and display exact API error if request fails
            Log::error('Grok API Error: ' . $response->status() . ' - ' . $response->body());
            $apiError = $response->json('error.message') ?? $response->json('error') ?? 'API Error (' . $response->status() . ')';
            $errorMsg = 'AI දෝෂයකි: ' . (is_string($apiError) ? $apiError : json_encode($apiError));

            return response()->json([
                'reply' => $errorMsg,
                'response' => $errorMsg,
                'answer' => $errorMsg,
                'message' => $errorMsg,
            ], 500);

        } catch (\Exception $e) {
            Log::error('Chatbot Exception: ' . $e->getMessage());
            $errorMsg = 'සම්බන්ධතා දෝෂයකි: ' . $e->getMessage();

            return response()->json([
                'reply' => $errorMsg,
                'response' => $errorMsg,
                'answer' => $errorMsg,
                'message' => $errorMsg,
            ], 500);
        }
    }
}