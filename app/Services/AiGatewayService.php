<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class AiGatewayService
{
    public const ENGINE_GROQ = 'GROQ LLAMA 3.3 // ONLINE';
    public const ENGINE_GEMINI = 'GEMINI 2.5 FLASH // ONLINE';
    public const ENGINE_OLLAMA = 'OLLAMA LOCAL // ONLINE';
    public const ENGINE_OFFLINE = 'LOCAL TELEMETRY // OFFLINE';

    /**
     * Send a prompt + optional multi-turn history to Groq (primary), Gemini, or Ollama local fallback.
     *
     * @param  array<int, array<string, string>>  $history
     * @return array{text: ?string, engine: string}
     */
    public function generate(string $systemPrompt, string $userMessage, array $history = []): array
    {
        if (function_exists('set_time_limit')) {
            @set_time_limit(180);
        }

        // 1. Primary Engine: Groq API (OpenAI-compatible)
        $groqKey = trim((string) config('services.groq.api_key', ''));
        if ($groqKey !== '') {
            $text = $this->callGroq($groqKey, $systemPrompt, $userMessage, $history);
            if ($text !== null) {
                return ['text' => $text, 'engine' => self::ENGINE_GROQ];
            }
        }

        // 2. Secondary Engine: Gemini API (if valid key configured)
        $geminiKey = trim((string) config('services.gemini.api_key', ''));
        $isValidGeminiKey = $geminiKey !== '' && ! str_contains($geminiKey, 'TempelKey');

        if ($isValidGeminiKey) {
            $text = $this->callGemini($geminiKey, $systemPrompt, $userMessage, $history);
            if ($text !== null) {
                return ['text' => $text, 'engine' => self::ENGINE_GEMINI];
            }
        }

        // 3. Local Fallback: Ollama (/api/chat)
        $ollamaUrl = config('services.ollama.url', 'http://127.0.0.1:11434');
        if (! empty($ollamaUrl)) {
            $text = $this->callOllama($ollamaUrl, $systemPrompt, $userMessage, $history);
            if ($text !== null) {
                return ['text' => $text, 'engine' => self::ENGINE_OLLAMA];
            }
        }

        return ['text' => null, 'engine' => self::ENGINE_OFFLINE];
    }

    /**
     * Call Groq OpenAI-compatible Chat Completions API.
     *
     * @param  array<int, array<string, string>>  $history
     */
    private function callGroq(string $apiKey, string $systemPrompt, string $message, array $history = []): ?string
    {
        $model = config('services.groq.model', 'llama-3.3-70b-versatile');
        $endpoint = 'https://api.groq.com/openai/v1/chat/completions';

        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
        ];
        foreach ($history as $item) {
            $text = trim((string) ($item['text'] ?? ''));
            if ($text !== '') {
                $messages[] = [
                    'role' => ($item['role'] ?? '') === 'assistant' ? 'assistant' : 'user',
                    'content' => $text,
                ];
            }
        }
        $messages[] = ['role' => 'user', 'content' => $message];

        try {
            $response = Http::withoutVerifying()
                ->timeout(30)
                ->withToken($apiKey)
                ->post($endpoint, [
                    'model' => $model,
                    'messages' => $messages,
                    'temperature' => 0.7,
                    'max_tokens' => 800,
                ]);

            if (! $response->successful()) {
                Log::error('Groq API Error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            }

            $text = data_get($response->json(), 'choices.0.message.content');

            return is_string($text) && trim($text) !== '' ? trim($text) : null;
        } catch (Throwable $e) {
            Log::error('Groq API Error', [
                'status' => null,
                'body' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Call Google Gemini 2.5 Flash REST API.
     *
     * @param  array<int, array<string, string>>  $history
     */
    private function callGemini(string $apiKey, string $systemPrompt, string $message, array $history = []): ?string
    {
        $model = config('services.gemini.model', 'gemini-2.5-flash');
        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

        $contents = [];
        foreach ($history as $item) {
            $role = ($item['role'] ?? '') === 'assistant' ? 'model' : 'user';
            $text = trim((string) ($item['text'] ?? ''));
            if ($text === '') {
                continue;
            }
            if (empty($contents) && $role === 'model') {
                continue;
            }
            $contents[] = [
                'role' => $role,
                'parts' => [['text' => $text]],
            ];
        }

        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $message]],
        ];

        try {
            $response = Http::withoutVerifying()
                ->timeout(30)
                ->withHeaders([
                    'x-goog-api-key' => $apiKey,
                ])
                ->post($endpoint, [
                    'systemInstruction' => [
                        'parts' => [['text' => $systemPrompt]],
                    ],
                    'contents' => $contents,
                    'generationConfig' => [
                        'temperature' => 0.7,
                        'maxOutputTokens' => 700,
                    ],
                ]);

            if (! $response->successful()) {
                Log::error('Gemini API Error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            }

            $text = data_get($response->json(), 'candidates.0.content.parts.0.text');

            return is_string($text) && trim($text) !== '' ? trim($text) : null;
        } catch (Throwable $e) {
            Log::error('Gemini API Error', [
                'status' => null,
                'body' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Call local Ollama REST API (/api/chat multi-turn, with /api/generate fallback).
     *
     * @param  array<int, array<string, string>>  $history
     */
    private function callOllama(string $baseUrl, string $systemPrompt, string $message, array $history = []): ?string
    {
        $rootUrl = preg_replace('#/api/(generate|chat)/?$#', '', rtrim($baseUrl, '/'));
        $model = config('services.ollama.model', 'hermes3:latest');

        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
        ];
        foreach ($history as $item) {
            $text = trim((string) ($item['text'] ?? ''));
            if ($text !== '') {
                $messages[] = [
                    'role' => ($item['role'] ?? '') === 'assistant' ? 'assistant' : 'user',
                    'content' => $text,
                ];
            }
        }
        $messages[] = ['role' => 'user', 'content' => $message];

        try {
            $chatResponse = Http::timeout(90)->post("{$rootUrl}/api/chat", [
                'model' => $model,
                'messages' => $messages,
                'stream' => false,
                'keep_alive' => '30m',
                'options' => [
                    'num_predict' => 350,
                    'temperature' => 0.6,
                ],
            ]);

            if ($chatResponse->successful()) {
                $text = data_get($chatResponse->json(), 'message.content');
                if (is_string($text) && trim($text) !== '') {
                    return trim($text);
                }
            }

            $transcript = collect($history)
                ->map(fn ($h) => strtoupper($h['role'] ?? 'USER') . ': ' . ($h['text'] ?? ''))
                ->implode("\n");
            $combinedPrompt = ($transcript !== '' ? "RIWAYAT CHAT:\n{$transcript}\n\n" : '') . "PERTANYAAN USER:\n{$message}";

            $genResponse = Http::timeout(90)->post("{$rootUrl}/api/generate", [
                'model' => $model,
                'system' => $systemPrompt,
                'prompt' => $combinedPrompt,
                'stream' => false,
                'keep_alive' => '30m',
                'options' => [
                    'num_predict' => 350,
                    'temperature' => 0.6,
                ],
            ]);

            if (! $genResponse->successful()) {
                return null;
            }

            $text = data_get($genResponse->json(), 'response');

            return is_string($text) && trim($text) !== '' ? trim($text) : null;
        } catch (Throwable) {
            return null;
        }
    }
}
