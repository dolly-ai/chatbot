<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GroqService
{
    protected string $endpoint = 'https://api.groq.com/openai/v1/chat/completions';

    public function chat(array $messages, int $maxTokens = 512): string
    {
        $response = Http::withToken(config('services.groq.api_key'))
            ->post($this->endpoint, [
                'model' => config('services.groq.model'),
                'messages' => $messages,
                'temperature' => 0.7,
                'max_tokens' => $maxTokens,
            ]);

        if ($response->failed()) {
            throw new \Exception('Groq API error: ' . $response->body());
        }

        return $response->json('choices.0.message.content');
    }
}
