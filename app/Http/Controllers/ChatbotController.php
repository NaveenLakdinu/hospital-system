<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
=======
use App\Models\ClinicSetting;
use App\Models\Doctor;
use App\Models\Specialty;
use Illuminate\Http\Client\Response;
use Illuminate\Http\JsonResponse;
>>>>>>> main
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
<<<<<<< HEAD
        // Extract user message from incoming request
=======
        if (ClinicSetting::getValue('allow_ai_chatbot', '1') === '0') {
            return $this->reply(
                'AI සේවාව දැනට පරිපාලනය විසින් තාවකාලිකව අක්‍රීය කර ඇත. කරුණාකර සායනය අමතන්න. / The AI assistant is currently disabled by clinic administration.',
                403
            );
        }

>>>>>>> main
        $userMessage = $request->input('message')
            ?? $request->input('prompt')
            ?? $request->input('question')
            ?? $request->input('query');

<<<<<<< HEAD
        if (empty(trim((string) $userMessage))) {
            $msg = 'කරුණාකර ඔබගේ පණිවිඩය ඇතුළත් කරන්න.';
            return response()->json([
                'reply' => $msg,
                'response' => $msg,
                'answer' => $msg,
                'message' => $msg,
            ], 422);
        }

        // Load OpenAI API key from .env
        $apiKey = trim((string) env('OPENAI_API_KEY'));

        if (empty($apiKey)) {
            $msg = '.env ගොනුවේ OPENAI_API_KEY ඇතුළත් කර නොමැත.';
            return response()->json([
                'reply' => $msg,
                'response' => $msg,
                'answer' => $msg,
                'message' => $msg,
            ], 500);
=======
        if (! is_string($userMessage) || trim($userMessage) === '' || mb_strlen($userMessage) > 4000) {
            return $this->reply('කරුණාකර ඔබගේ පණිවිඩය ඇතුළත් කරන්න. / Please enter a valid message.', 422);
        }

        $userMessage = trim($userMessage);
        $apiKey = trim((string) config('services.gemini.key'));
        $model = trim((string) config('services.gemini.model', 'gemini-2.5-flash'));

        if ($apiKey !== '' && $model !== '') {
            $reply = $this->askGemini($apiKey, $model, $userMessage);

            if ($reply !== null) {
                return $this->reply($reply);
            }

            Log::warning('Gemini unavailable; using clinic-aware fallback responder.');
>>>>>>> main
        }

        return $this->reply($this->clinicFallbackReply($userMessage));
    }

    /**
     * Build the live system prompt, including the current clinic directory.
     */
    private function geminiSystemPrompt(): string
    {
        $clinicName = 'Family Care Medical Center';
        $directoryContext = 'Live clinic directory data is temporarily unavailable. '
            . 'Ask the patient to contact the clinic for current doctor and schedule information.';

        try {
<<<<<<< HEAD
            $model = trim((string) env('OPENAI_MODEL', 'gpt-4o-mini'));
            $url = 'https://api.openai.com/v1/chat/completions';

            $systemPrompt = "You are MediCare24 AI Health Assistant, a helpful and polite medical support assistant for MediCare24 Hospital. Answer clearly in the same language the user asks (Sinhala or English). Provide general health guidance only, never prescribe medications or dosages, and remind patients to consult a qualified MediCare24 doctor for an official diagnosis.";

            // Send chat completion request to OpenAI API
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
=======
            $directory = $this->clinicDirectory();
            $clinicName = $directory['clinic_name'];
            $directoryContext = $this->formatClinicContext($directory);
        } catch (\Throwable $e) {
            Log::warning('Chatbot clinic context lookup failed.', ['exception_type' => $e::class]);
        }

        return "You are the AI Health Assistant for {$clinicName}. You are a helpful and polite medical "
            . 'support assistant. Answer clearly in the same language the patient uses (Sinhala or English). '
            . 'Use the live clinic directory below to answer questions about this clinic, its doctors, '
            . 'specializations, consultation fees, clinic hours, and doctor schedules. The directory is '
            . 'authoritative current data. Never claim that you do not have access to doctor timetables or '
            . 'clinic details when they are listed below. If a specific doctor or schedule is not listed, '
            . 'say it is not in the current directory and advise contacting the clinic. Provide general '
            . "health guidance, but never prescribe medicines and remind patients to consult a qualified "
            . "{$clinicName} doctor for an official diagnosis.\n\n"
            . $directoryContext;
    }

    /**
     * Load the clinic directory used by both live AI and the fallback responder.
     *
     * @return array{
     *     clinic_name: string,
     *     address: string,
     *     phone: string,
     *     email: string,
     *     opening_time: string,
     *     closing_time: string,
     *     specialties: array<int, string>,
     *     doctors: \Illuminate\Support\Collection<int, Doctor>
     * }
     */
    private function clinicDirectory(): array
    {
        $clinicName = trim((string) ClinicSetting::getValue('clinic_name', 'Family Care Medical Center'));

        if ($clinicName === '') {
            $clinicName = 'Family Care Medical Center';
        }

        $doctors = Doctor::query()
            ->with([
                'user',
                'schedules' => fn ($query) => $query->where('is_active', true),
            ])
            ->orderBy('id')
            ->limit(50)
            ->get();

        $specialties = Specialty::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->pluck('name')
            ->filter()
            ->values()
            ->all();

        if ($specialties === []) {
            $specialties = $doctors->pluck('specialization')->filter()->unique()->values()->all();
        }

        return [
            'clinic_name' => $clinicName,
            'address' => (string) ClinicSetting::getValue('clinic_address', ''),
            'phone' => (string) ClinicSetting::getValue('clinic_phone', ''),
            'email' => (string) ClinicSetting::getValue('clinic_email', ''),
            'opening_time' => (string) ClinicSetting::getValue('opening_time', ''),
            'closing_time' => (string) ClinicSetting::getValue('closing_time', ''),
            'specialties' => $specialties,
            'doctors' => $doctors,
        ];
    }

    /**
     * Format the live clinic directory as plain text for Gemini.
     *
     * @param  array{
     *     clinic_name: string,
     *     address: string,
     *     phone: string,
     *     email: string,
     *     opening_time: string,
     *     closing_time: string,
     *     specialties: array<int, string>,
     *     doctors: \Illuminate\Support\Collection<int, Doctor>
     * }  $directory
     */
    private function formatClinicContext(array $directory): string
    {
        $lines = [
            'LIVE CLINIC DIRECTORY (current database data)',
            'Clinic name: ' . $directory['clinic_name'],
        ];

        if ($directory['address'] !== '') {
            $lines[] = 'Address: ' . $directory['address'];
        }
        if ($directory['phone'] !== '') {
            $lines[] = 'Phone: ' . $directory['phone'];
        }
        if ($directory['email'] !== '') {
            $lines[] = 'Email: ' . $directory['email'];
        }
        if ($directory['opening_time'] !== '' || $directory['closing_time'] !== '') {
            $lines[] = 'Opening hours: '
                . trim($directory['opening_time'] . ' - ' . $directory['closing_time'], ' -');
        }

        $lines[] = '';
        $lines[] = 'Active specializations:';
        if ($directory['specialties'] === []) {
            $lines[] = '- No active specializations are currently listed.';
        } else {
            foreach ($directory['specialties'] as $specialty) {
                $lines[] = '- ' . $specialty;
            }
        }

        $lines[] = '';
        $lines[] = 'Doctors and active schedules:';

        if ($directory['doctors']->isEmpty()) {
            $lines[] = '- No doctors are currently listed in the directory.';
        } else {
            foreach ($directory['doctors'] as $doctor) {
                $lines[] = '- ' . $this->doctorName($doctor);

                if (trim((string) $doctor->specialization) !== '') {
                    $lines[] = '  Specialization: ' . $doctor->specialization;
                }
                if (trim((string) $doctor->qualification) !== '') {
                    $lines[] = '  Qualifications: ' . $doctor->qualification;
                }
                if ($doctor->consultation_fee !== null) {
                    $lines[] = '  Consultation fee: LKR ' . number_format((float) $doctor->consultation_fee, 2);
                }
                if (trim((string) $doctor->room_number) !== '') {
                    $lines[] = '  Room: ' . $doctor->room_number;
                }

                $schedules = $this->formatSchedules($doctor, null);
                $lines[] = '  Active schedules: '
                    . ($schedules !== '' ? $schedules : 'No active schedules published');
            }
        }

        return implode("\n", $lines);
    }

    /**
     * Send a request to Gemini and return its text, or null on any failure.
     */
    private function askGemini(string $apiKey, string $model, string $userMessage): ?string
    {
        $payload = [
            'systemInstruction' => [
                'parts' => [
                    ['text' => $this->geminiSystemPrompt()],
                ],
            ],
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        ['text' => $userMessage],
                    ],
                ],
            ],
        ];

        foreach ($this->geminiRequestTargets($apiKey, $model) as [$endpoint, $url, $headers]) {
            try {
                $response = Http::acceptJson()
                    ->asJson()
                    ->withHeaders($headers)
                    ->connectTimeout(max(1, (int) config('services.gemini.connect_timeout', 5)))
                    ->timeout(max(1, (int) config('services.gemini.timeout', 15)))
                    ->post($url, $payload);
            } catch (\Throwable $e) {
                Log::warning('Gemini API connection failed.', [
                    'endpoint' => $endpoint,
                    'exception_type' => $e::class,
>>>>>>> main
                ]);

                return null;
            }

            if ($response->successful()) {
<<<<<<< HEAD
                $data = $response->json();
                $reply = $data['choices'][0]['message']['content']
                    ?? 'පිළිතුරක් ලබා ගැනීමට නොහැකි විය. නැවත උත්සාහ කරන්න.';
=======
                $reply = trim((string) data_get($response->json(), 'candidates.0.content.parts.0.text', ''));
>>>>>>> main

                if ($reply !== '') {
                    return $reply;
                }

                $this->logGeminiFailure($response, $endpoint, 'empty response');

                continue;
            }

<<<<<<< HEAD
            // Log and display exact OpenAI error if request fails
            Log::error('OpenAI API Error: ' . $response->status() . ' - ' . $response->body());
            $apiError = $response->json('error.message') ?? 'API Error (' . $response->status() . ')';
            $errorMsg = 'AI දෝෂයකි: ' . $apiError;
=======
            $this->logGeminiFailure($response, $endpoint);
>>>>>>> main

            // AQ. keys use Vertex first. If that project has the Vertex API
            // disabled or rejects the endpoint/model, try the Gemini endpoint.
            if (! in_array($response->status(), [400, 401, 403, 404], true)) {
                return null;
            }
        }

<<<<<<< HEAD
        } catch (\Exception $e) {
            Log::error('Chatbot Exception: ' . $e->getMessage());
            $errorMsg = 'සම්බන්ධතා දෝෂයකි: ' . $e->getMessage();
=======
        return null;
    }
>>>>>>> main

    /**
     * Resolve the Gemini/Vertex endpoint candidates and auth method.
     *
     * AQ. keys use Vertex AI express mode first (x-goog-api-key header). If
     * Vertex is unavailable for the key's project, the same key is retried
     * against Gemini AI Studio, which also accepts AQ. keys via the header.
     * AIza keys use the standard Gemini endpoint with the key query parameter.
     *
     * @return array<int, array{0: string, 1: string, 2: array<string, string>}>
     */
    private function geminiRequestTargets(string $apiKey, string $model): array
    {
        $encodedModel = rawurlencode($model);
        $studioUrl = 'https://generativelanguage.googleapis.com/v1beta/models/'
            . $encodedModel . ':generateContent';

        if (str_starts_with($apiKey, 'AQ.')) {
            return [
                [
                    'vertex',
                    "https://aiplatform.googleapis.com/v1/publishers/google/models/{$encodedModel}:generateContent",
                    ['x-goog-api-key' => $apiKey],
                ],
                [
                    'gemini',
                    $studioUrl,
                    ['x-goog-api-key' => $apiKey],
                ],
            ];
        }

        return [
            [
                'gemini',
                $studioUrl . '?key=' . rawurlencode($apiKey),
                [],
            ],
        ];
    }

    /**
     * Log safe provider metadata without exposing raw response bodies.
     */
    private function logGeminiFailure(Response $response, string $endpoint, ?string $context = null): void
    {
        $payload = $response->json();

        $details = [
            'endpoint' => $endpoint,
            'status' => $response->status(),
            'google_status' => data_get($payload, 'error.status'),
            'reason' => data_get($payload, 'error.details.0.reason'),
            'context' => $context,
        ];

        Log::warning('Gemini API request failed.', array_filter(
            $details,
            fn ($value) => $value !== null && $value !== ''
        ));
    }

    /**
     * Build a helpful answer from real clinic data when Gemini is unavailable.
     */
    private function clinicFallbackReply(string $userMessage): string
    {
        $isSinhala = (bool) preg_match('/[\x{0D80}-\x{0DFF}]/u', $userMessage);

        try {
            $directory = $this->clinicDirectory();

            $lines = $isSinhala
                ? $this->buildSinhalaFallback(
                    $directory['clinic_name'],
                    $directory['address'],
                    $directory['phone'],
                    $directory['email'],
                    $directory['opening_time'],
                    $directory['closing_time'],
                    $directory['specialties'],
                    $directory['doctors']
                )
                : $this->buildEnglishFallback(
                    $directory['clinic_name'],
                    $directory['address'],
                    $directory['phone'],
                    $directory['email'],
                    $directory['opening_time'],
                    $directory['closing_time'],
                    $directory['specialties'],
                    $directory['doctors']
                );

            return implode("\n", $lines);
        } catch (\Throwable $e) {
            Log::warning('Chatbot fallback data lookup failed.', ['exception_type' => $e::class]);

            return $isSinhala
                ? "AI සේවාව දැනට ලබාගත නොහැක. කරුණාකර සායනය අමතන්න හෝ පසුව නැවත උත්සාහ කරන්න."
                : 'The AI assistant is temporarily unavailable. Please contact the clinic or try again shortly.';
        }
    }

    /**
     * @param  array<int, string>  $specialties
     * @param  \Illuminate\Support\Collection<int, Doctor>  $doctors
     * @return array<int, string>
     */
    private function buildEnglishFallback(
        string $clinicName,
        string $address,
        string $phone,
        string $email,
        string $openingTime,
        string $closingTime,
        array $specialties,
        $doctors
    ): array {
        $lines = [
            "**{$clinicName} — Clinic Assistant**",
            'Live AI is temporarily unavailable, so I am answering from our clinic directory.',
            '',
            '**Clinic information**',
        ];

        if ($address !== '') {
            $lines[] = "* Address: {$address}";
        }
        if ($phone !== '') {
            $lines[] = "* Phone: {$phone}";
        }
        if ($email !== '') {
            $lines[] = "* Email: {$email}";
        }
        if ($openingTime !== '' || $closingTime !== '') {
            $lines[] = '* Opening hours: ' . trim($openingTime . ' - ' . $closingTime, ' -');
        }

        if ($specialties !== []) {
            $lines[] = '';
            $lines[] = '**Specializations available**';
            foreach (array_slice($specialties, 0, 10) as $specialty) {
                $lines[] = "* {$specialty}";
            }
        }

        $lines[] = '';
        $lines[] = '**Available doctors and schedules**';

        if ($doctors->isEmpty()) {
            $lines[] = '* No doctor schedules are published right now. Please call the clinic for the latest availability.';
        } else {
            foreach ($doctors->take(8) as $doctor) {
                $lines[] = $this->formatEnglishDoctor($doctor);
            }
        }

        $lines[] = '';
        $lines[] = '**Booking an appointment**';
        $lines[] = '* Use the Doctors page to book online'
            . ($phone !== '' ? " or call {$phone}." : '.');

        $lines[] = '';
        $lines[] = '*This is general clinic information, not a medical diagnosis. Please consult a qualified doctor for medical advice.*';

        return $lines;
    }

    /**
     * @param  array<int, string>  $specialties
     * @param  \Illuminate\Support\Collection<int, Doctor>  $doctors
     * @return array<int, string>
     */
    private function buildSinhalaFallback(
        string $clinicName,
        string $address,
        string $phone,
        string $email,
        string $openingTime,
        string $closingTime,
        array $specialties,
        $doctors
    ): array {
        $lines = [
            "**{$clinicName} — සායන සහායක**",
            'AI සේවාව තාවකාලිකව නොමැති බැවින් සායනයේ දත්ත භාවිතයෙන් පිළිතුරු දෙමි.',
            '',
            '**සායන තොරතුරු**',
        ];

        if ($address !== '') {
            $lines[] = "* ලිපිනය: {$address}";
        }
        if ($phone !== '') {
            $lines[] = "* දුරකථනය: {$phone}";
        }
        if ($email !== '') {
            $lines[] = "* ඊමේල්: {$email}";
        }
        if ($openingTime !== '' || $closingTime !== '') {
            $lines[] = '* විවෘත වේලාවන්: ' . trim($openingTime . ' - ' . $closingTime, ' -');
        }

        if ($specialties !== []) {
            $lines[] = '';
            $lines[] = '**ලබාගත හැකි විශේෂඥතා**';
            foreach (array_slice($specialties, 0, 10) as $specialty) {
                $lines[] = "* {$specialty}";
            }
        }

        $lines[] = '';
        $lines[] = '**වෛද්‍යවරු සහ වේලාවන්**';

        if ($doctors->isEmpty()) {
            $lines[] = '* මෙම මොහොතේ වෛද්‍ය වේලාවන් ප්‍රකාශයට පත් කර නැත. නවතම තොරතුරු සඳහා සායනය අමතන්න.';
        } else {
            foreach ($doctors->take(8) as $doctor) {
                $lines[] = $this->formatSinhalaDoctor($doctor);
            }
        }

        $lines[] = '';
        $lines[] = '**Appointment වෙන් කිරීම**';
        $lines[] = '* Doctors පිටුවෙන් online appointment එකක් වෙන් කරන්න'
            . ($phone !== '' ? " හෝ {$phone} අමතන්න." : '.');

        $lines[] = '';
        $lines[] = '*මෙය සාමාන්‍ය සායන තොරතුරු පමණි. වෛද්‍ය උපදෙස් සඳහා සුදුසුකම් ලත් වෛද්‍යවරයෙකු හමුවන්න.*';

        return $lines;
    }

    private function formatEnglishDoctor(Doctor $doctor): string
    {
        $name = $this->doctorName($doctor);
        $details = array_filter([$doctor->specialization, $doctor->qualification]);
        $schedules = $this->formatSchedules($doctor);

        $line = "* {$name}";
        if ($details !== []) {
            $line .= ' — ' . implode(', ', $details);
        }
        $line .= $schedules !== '' ? " ({$schedules})" : ' (schedule not published)';

        if ($doctor->consultation_fee !== null) {
            $line .= ' | Fee: LKR ' . number_format((float) $doctor->consultation_fee, 2);
        }

        return $line;
    }

    private function formatSinhalaDoctor(Doctor $doctor): string
    {
        $name = $this->doctorName($doctor);
        $details = array_filter([$doctor->specialization, $doctor->qualification]);
        $schedules = $this->formatSchedules($doctor);

        $line = "* {$name}";
        if ($details !== []) {
            $line .= ' — ' . implode(', ', $details);
        }
        $line .= $schedules !== '' ? " ({$schedules})" : ' (වේලාවන් ප්‍රකාශයට පත් කර නැත)';

        if ($doctor->consultation_fee !== null) {
            $line .= ' | ගාස්තුව: රු. ' . number_format((float) $doctor->consultation_fee, 2);
        }

        return $line;
    }

    private function doctorName(Doctor $doctor): string
    {
        $name = trim((string) optional($doctor->user)->name);

        if ($name === '') {
            return 'Doctor';
        }

        return preg_match('/^dr\.?\s/i', $name) ? $name : 'Dr. ' . $name;
    }

    private function formatSchedules(Doctor $doctor, ?int $limit = 4): string
    {
        $schedules = $doctor->schedules;

        if ($limit !== null) {
            $schedules = $schedules->take($limit);
        }

        return $schedules
            ->map(function ($schedule) {
                $start = substr((string) $schedule->start_time, 0, 5);
                $end = substr((string) $schedule->end_time, 0, 5);

                return trim("{$schedule->day_of_week} {$start}-{$end}");
            })
            ->filter()
            ->implode(', ');
    }

    private function reply(string $reply, int $status = 200): JsonResponse
    {
        return response()->json([
            'reply' => $reply,
            'response' => $reply,
            'answer' => $reply,
            'message' => $reply,
        ], $status);
    }
}
