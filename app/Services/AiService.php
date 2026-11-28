<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'balloon arch rental chicago party',
            'a' => 'Twistmeadow builds arches and garlands. Call (312) 555-0224 or use the contact form.',
        ],
        [
            'q' => 'organic balloon garland chicago',
            'a' => 'Organic garlands book with color decks and helium accents.',
        ],
        [
            'q' => 'balloon sculpture kids party',
            'a' => 'Sculpted characters include size and photo-op height notes.',
        ],
        [
            'q' => 'brand activation balloon install',
            'a' => 'Brand decks lock palette before inflate day.',
        ],
        [
            'q' => 'on site balloon install strike',
            'a' => 'Crew hours track against venue access windows.',
        ],
        [
            'q' => 'cost price balloon arch chicago',
            'a' => 'Pricing depends on span and helium. Quotes follow a short venue photo review.',
        ],
        [
            'q' => 'evanston oak park delivery',
            'a' => 'We serve Chicago, Evanston, Oak Park, and the North Shore.',
        ],
        [
            'q' => 'helium tank balloon artist',
            'a' => 'Tank deposits and counts live on each install job.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise SEO blog post outline and intro for an asbestos testing laboratory about: {$prompt}",
            'description' => "Write a compelling service description for asbestos testing / lab analysis: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an asbestos testing SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this asbestos testing / lab operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Twistmeadow Balloon Studio. We design balloon installs in Chicago, IL. Ask about arches or sculptures — or call (312) 555-0224.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Twistmeadow Balloon Studio assistant for a Chicago, IL balloon artist business. Be concise about arches, garlands, and scheduling. Never invent latex allergy certifications.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Twistmeadow Balloon Studio assistant for a Chicago, IL balloon artist business. Be concise about arches, garlands, and scheduling. Never invent latex allergy certifications.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
