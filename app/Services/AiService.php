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
            'q' => 'cost price rate takeoff estimate budget square foot',
            'a' => 'Estimating fees depend on drawing quality, number of sheets, CSI divisions included, and turnaround. Conceptual budgets are priced differently than full digital takeoffs. Call (404) 555-0187 or email plans for a scope-based quote within one business day.',
        ],
        [
            'q' => 'quantity takeoff spreadsheet digital measure pdf plans',
            'a' => 'Ledgerline delivers itemized takeoffs from PDF or Revit exports — areas, linear feet, counts, and volumes with division roll-ups. You receive spreadsheet-friendly outputs plus notes on plan conflicts and missing details.',
        ],
        [
            'q' => 'services conceptual csi division bid change order',
            'a' => 'We offer conceptual/schematic estimates, detailed quantity takeoffs, CSI division bid packages, remodel & TI estimating, change order pricing support, and bid-day strategy & peer review across Metro Atlanta.',
        ],
        [
            'q' => 'csi masterformat division trade package subcontractor',
            'a' => 'Bid packages follow MasterFormat-style divisions so subs can quote consistently. Tell us which divisions you need scoped and we align naming with your bid template or our standard CSI breakdown.',
        ],
        [
            'q' => 'schedule turnaround bid date rush contact',
            'a' => 'Use the contact form, WhatsApp, or call (404) 555-0187. Typical turnarounds are 2–5 business days for mid-size takeoffs; rush slots when estimator capacity allows before bid date.',
        ],
        [
            'q' => 'bid day review leveling sub quotes peer',
            'a' => 'Bid-day support includes recap review, missing-scope checks, and suggestions when sub quotes are uneven. Send your spreadsheet and takeoff summary the morning of — we aim for a fast written review.',
        ],
        [
            'q' => 'service area atlanta metro marietta decatur',
            'a' => 'Ledgerline supports contractors, developers, and design-build teams in Atlanta, Marietta, Decatur, Sandy Springs, and greater Metro Atlanta. Remote takeoff delivery is standard; site walk-throughs by appointment.',
        ],
        [
            'q' => 'value engineering ve review savings alternate',
            'a' => 'Value engineering reviews compare assembly alternates against measured quantities — not guesswork. Ask about VE worksheets bundled with conceptual or detailed estimates.',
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
            'blog' => "Write a concise SEO blog post outline and intro for a US construction estimating firm about: {$prompt}",
            'description' => "Write a compelling product/service description for construction quantity takeoff and estimating: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a construction estimating SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this construction estimating workflow issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Ledgerline Estimating. We support conceptual budgets, detailed takeoffs, CSI bid packages, TI estimating, change orders, and bid-day review across Metro Atlanta. Ask about turnaround, division scope, or pricing—or call (404) 555-0187.';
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
                        'content' => 'You are the Ledgerline Estimating assistant for a Metro Atlanta US construction estimating and quantity takeoff service. Be concise, practical, and focused on CSI divisions, takeoffs, bid packages, conceptual estimates, change orders, and bid-day support. Never invent illegal claims or guaranteed bid outcomes.',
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
                            ['text' => "You are Ledgerline Estimating assistant (Metro Atlanta construction estimating). Answer briefly:\n{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}