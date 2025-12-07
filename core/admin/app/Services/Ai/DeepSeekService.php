<?php

namespace App\Services\Ai;

use Illuminate\Support\Facades\Http;

class DeepSeekService extends BaseService
{
    public function __construct()
    {
        $this->setup('openai');
    }

    public function process(?string $prompt = null): array
    {
        $prompt = $prompt ?: self::$prompt;

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer '.self::$key,
        ])->timeout(seconds: 60 * self::$timeout)->post(self::$api, [
            'model' => self::$model,
            'messages' => [
                ['role' => 'system', 'content' => 'You are a helpful assistant.'],
                ['role' => 'user', 'content' => $prompt],
            ],
            'response_format' => 'json_object',
            'temperature' => 0.3
        ]);

        $json = $response->json();
        // Store token usages for logging
        $usage = $json['usage'];
        if (isset($usage['prompt_tokens'])) {
            $this->storeTokenUsage([
                'model' => self::$modal,
                'prompt_token_count' => $usage['prompt_tokens'] ?? 0,
                'completion_tokens' => $usage['completion_tokens'] ?? 0,
                'total_token_count' => $usage['total_tokens'] ?? 0,
            ]);
        }

        // Extract content
        $text = data_get($json, 'choices.0.message.content');

        // Clean up possible code block markdown (if present)
        $cleaned = trim($text);
        $cleaned = preg_replace('/^```json|^```|```$/m', '', $cleaned);

        // Decode JSON string safely
        $data = json_decode($cleaned, true, 512, JSON_THROW_ON_ERROR);

        return is_array($data) ? $data : [];
    }

    public function getPrompt(): string
    {
        return self::$prompt;
    }
}
