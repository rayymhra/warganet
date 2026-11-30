<?php
namespace App\Services;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiClassificationService {
    const CATEGORIES = ['flood', 'fire', 'fallen_tree', 'road_damage', 'power_outage', 'other'];

    /**
     * Mengembalikan ['category','confidence','severity'] atau null jika AI tidak bisa dihubungi.
     * 'category' null bila AI membalas kategori di luar daftar insiden. Tidak pernah menebak.
     */
    public function classify(string $description, string $location): ?array {
        try {
            $res = Http::timeout((int) env('AI_SERVICE_TIMEOUT', 10))
                ->post(rtrim(env('AI_SERVICE_URL', 'http://127.0.0.1:8000'), '/') . '/analisis', ['text' => $description]);
            if (!$res->successful()) {
                Log::warning('AI classification HTTP ' . $res->status() . ': ' . $res->body());
                return null;
            }

            $d = $res->json();
            $a = $d['ai_analysis'] ?? $d;                       // format sekarang: ai_analysis.kategori
            $raw = $a['category'] ?? $a['kategori'] ?? null;
            $cat = $this->normalize($raw);

            if (!$cat) Log::warning('AI classification: kategori tidak dikenali: ' . json_encode($raw, JSON_UNESCAPED_UNICODE));

            return [
                'category'   => $cat,
                'confidence' => isset($a['confidence']) ? (float) $a['confidence'] : null,
                'severity'   => $a['severity'] ?? $a['urgensi'] ?? null,   // "Normal", dst. tampil apa adanya
            ];
        } catch (\Throwable $e) {
            Log::warning('AI classification failed: ' . $e->getMessage());
            return null;
        }
    }

    // Hanya kecocokan persis: kode (flood) atau label Indonesia (Banjir)
    private function normalize($raw): ?string {
        if (!is_string($raw)) return null;
        $t = mb_strtolower(trim($raw));
        if (in_array($t, self::CATEGORIES, true)) return $t;
        foreach (config('warganet.incident') as $code => $label) {
            if (mb_strtolower($label) === $t) return $code;
        }
        return null;
    }
}