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
            'q' => 'duct cleaning residential home how often schedule',
            'a' => 'Most Charlotte homes benefit from duct cleaning every 3–5 years, sooner with pets, renovations, or allergy concerns. Call ClearBreeze Ductworks at (704) 555-0186 to schedule a camera inspection and estimate.',
        ],
        [
            'q' => 'commercial office hvac duct cleaning after hours',
            'a' => 'We stage commercial HVAC duct cleaning around your operating hours — evenings and weekends are common. Facilities managers receive zone photos and completion notes for PM records.',
        ],
        [
            'q' => 'cost price estimate quote duct cleaning',
            'a' => 'Pricing depends on system size, number of registers, accessibility, and whether sanitizing or camera inspection is included. ClearBreeze provides written estimates after a walkthrough or video review — call (704) 555-0186.',
        ],
        [
            'q' => 'dryer vent lint addon tumble time',
            'a' => 'Dryer vent clearing is available as a light add-on when we are already on site for duct work. Our primary specialty is HVAC supply and return ducts; dryer vents are optional, not the main service.',
        ],
        [
            'q' => 'sanitizing antimicrobial fogging mold bacteria',
            'a' => 'Antimicrobial fogging is applied after mechanical agitation and vacuum — never instead of cleaning. We use EPA-registered products where appropriate and document treated zones.',
        ],
        [
            'q' => 'camera inspection video before after',
            'a' => 'Camera duct inspections show trunk and branch conditions before cleaning and confirm results afterward. Stills are included with your estimate and completion packet.',
        ],
        [
            'q' => 'charlotte nc service area uptown south end ballantyne',
            'a' => 'ClearBreeze Ductworks serves Charlotte, NC and nearby communities including Uptown, South End, Ballantyne, and surrounding neighborhoods. Reach us at (704) 555-0186 or hello@clearbreezeductworks.com.',
        ],
        [
            'q' => 'register return grille vent dirty dusty',
            'a' => 'We remove, wash, and reinstall supply registers and return grilles, wipe boot cavities, and reseat covers so visible vents match the cleaned ductwork behind the walls.',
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
            'blog' => "Write a concise SEO blog post outline and intro for an air duct cleaning company about: {$prompt}",
            'description' => "Write a compelling service description for HVAC duct cleaning and airflow restoration: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an air duct cleaning SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this duct cleaning operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching ClearBreeze Ductworks. We provide residential and commercial HVAC duct cleaning, camera inspections, sanitizing fogging, and register cleaning across Charlotte, NC. Ask about scheduling — or call (704) 555-0186.';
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
                        'content' => 'You are the ClearBreeze Ductworks assistant for a Charlotte, NC air duct cleaning company. Be concise and practical about residential and commercial HVAC duct cleaning, dryer vent add-ons, antimicrobial fogging, camera inspections, and register cleaning. Never invent illegal or unsafe claims.',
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
                            ['text' => "You are ClearBreeze Ductworks assistant (Charlotte HVAC duct cleaning). Answer briefly:\n{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
