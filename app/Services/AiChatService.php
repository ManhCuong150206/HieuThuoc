<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use LogicException;
use RuntimeException;

class AiChatService
{
    public function reply(string $message): string
    {
        $key = config('services.gemini.key');
        $model = config('services.gemini.model');

        if (! is_string($key) || trim($key) === '' || ! is_string($model) || trim($model) === '') {
            throw new LogicException('Missing Gemini configuration.');
        }

        $response = Http::acceptJson()
            ->withHeaders(['x-goog-api-key' => trim($key)])
            ->withoutRedirecting()
            ->connectTimeout(5)
            ->timeout(20)
            ->post('https://generativelanguage.googleapis.com/v1beta/models/'.rawurlencode(trim($model)).':generateContent', [
                'system_instruction' => [
                    'parts' => [['text' => config('services.gemini.system_prompt')]],
                ],
                'contents' => [
                    ['role' => 'user', 'parts' => [['text' => $message]]],
                ],
                'generationConfig' => ['maxOutputTokens' => 768],
            ])
            ->throw();

        $parts = $response->json('candidates.0.content.parts');

        if (! $response->successful() || ! is_array($parts)) {
            throw new RuntimeException('Gemini returned no reply.');
        }

        $texts = [];

        foreach ($parts as $part) {
            if (is_string($part['text'] ?? null) && ! ($part['thought'] ?? false)) {
                $texts[] = $part['text'];
            }
        }

        $reply = trim(implode('', $texts));

        if ($reply === '') {
            throw new RuntimeException('Gemini returned an empty reply.');
        }

        return $reply;
    }
}
