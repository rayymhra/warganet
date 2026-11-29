
<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiClassificationService
{
    const CATEGORIES = [
        'flood',
        'fire',
        'fallen_tree',
        'road_damage',
        'power_outage',
        'other',
    ];

    public function classify(string $description, string $location): ?array
    {
        try {
            $res = Http::timeout((int) env('AI_SERVICE_TIMEOUT', 30))
                ->post(
                    rtrim(env('AI_SERVICE_URL', 'http://127.0.0.1:8000'), '/') . '/analisis',
                    [
                        'text' => $description,
                    ]
                );

            if (!$res->successful()) {
                Log::warning('AI classification HTTP ' . $res->status() . ': ' . $res->body());
                return null;
            }

            $d = $res->json();
            $analysis = $d['ai_analysis'] ?? [];

            $rawCategory = $analysis['kategori'] ?? null;
            $category = $this->normalizeCategory($rawCategory);

            if (!$category) {
                Log::warning('AI classification: kategori tidak dikenali: ' . json_encode($rawCategory, JSON_UNESCAPED_UNICODE));
                return null;
            }

            return [
                'category'   => $category,
                'confidence' => null,
                'severity'   => $analysis['urgensi'] ?? null,
                'summary'    => $analysis['ringkasan'] ?? null,
                'impact'     => $analysis['analisis_dampak'] ?? null,
                'trigger_eas' => $d['trigger_eas'] ?? false,
            ];

        } catch (\Throwable $e) {
            Log::warning('AI classification failed: ' . $e->getMessage());
            return null;
        }
    }

    private function normalizeCategory(?string $raw): ?string
    {
        if (!$raw) {
            return null;
        }

        $mapping = [
            'Banjir'         => 'flood',
            'Kebakaran'      => 'fire',
            'Pohon Tumbang'  => 'fallen_tree',
            'Jalan Rusak'    => 'road_damage',
            'Listrik Padam'  => 'power_outage',
            'Lainnya'        => 'other',
        ];

        foreach ($mapping as $label => $code) {
            if (mb_strtolower(trim($raw)) === mb_strtolower($label)) {
                return $code;
            }
        }

        return in_array($raw, self::CATEGORIES, true) ? $raw : null;
    }
}
