<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * ActivityService: Aggregator untuk semua aktivitas jemaat
 * 
 * Menggabungkan aktivitas dari berbagai sumber:
 * - Refleksi khotbah
 * - Like khotbah & kesaksian
 * - Bookmark khotbah
 * - Done khotbah (selesai & mulai)
 * - Report kesaksian
 * - Create kesaksian
 * 
 * Fitur:
 * - Normalisasi struktur data
 * - Deduplicasi aktivitas yang sama
 * - Sort global berdasarkan created_at (descending)
 * - Limit hasil
 */
class ActivityService
{
    /**
     * Aggregate aktivitas dari multiple sources
     * 
     * @param array $providers Array of closures yang menghasilkan aktivitas
     * @param int $limit Maksimal aktivitas yang dikembalikan
     * @return Collection
     */
    public function aggregate(array $providers, int $limit = 10): Collection
    {
        $items = collect();

        // Merge semua aktivitas dari providers
        foreach ($providers as $provider) {
            if (is_callable($provider)) {
                try {
                    $activities = $provider();
                    if (is_iterable($activities)) {
                        $items = $items->concat(
                            collect($activities)
                                ->map(fn ($i) => $this->normalize($i))
                                ->filter(fn ($i) => $i !== null)
                        );
                    }
                } catch (\Exception $e) {
                    // Log error tapi jangan stop proses
                    \Log::warning('ActivityService provider error: ' . $e->getMessage());
                }
            }
        }

        // Deduplicasi → Sort → Limit
        return $this->dedupe($items)
            ->sortByDesc(fn ($i) => $i['created_at'])
            ->take($limit)
            ->values();
    }

    /**
     * Normalize struktur aktivitas ke format konsisten
     * 
     * @param array $item
     * @return array
     */
    public function normalize(array $item): array
    {
        if (!isset($item['created_at'])) {
            return null; // Wajib pakai timestamp asli
        }

        $createdAt = $item['created_at'];

        try {
            if (!($createdAt instanceof Carbon)) {
                $createdAt = Carbon::parse($createdAt);
            }
        } catch (\Throwable $e) {
            return null;
        }

        return [
            'type'       => $item['type'] ?? 'unknown',
            'title'      => $item['title'] ?? '–',
            'subject'    => $item['subject'] ?? null,
            'text'       => $item['text'] ?? null,
            'khotbah'    => $item['khotbah'] ?? null,
            'kesaksian'  => $item['kesaksian'] ?? null,
            'created_at' => $createdAt,
        ];
    }

    /**
     * Deduplicate aktivitas berdasarkan type + target id
     * 
     * Jika ada duplikasi, ambil yang paling baru (latest).
     * 
     * @param Collection $items
     * @return Collection
     */
    private function dedupe(Collection $items): Collection
    {
        // Group by key, kemudian ambil yang latest per group
        return $items->groupBy(fn ($i) => $this->makeKey($i))
            ->map(fn ($group) => $group->sortByDesc('created_at')->first())
            ->filter();
    }

    /**
     * Buat unique key untuk deduplicasi
     * 
     * Format: "type|target_id_atau_title"
     * 
     * @param array $item
     * @return string
     */
    private function makeKey(array $i): string
    {
        $targetId = null;

        if (isset($i['khotbah']) && $i['khotbah']) {
            $targetId = $i['khotbah']->id_khotbah ?? $i['khotbah']->id ?? null;
        } elseif (isset($i['kesaksian']) && $i['kesaksian']) {
            $targetId = $i['kesaksian']->id_kesaksian ?? $i['kesaksian']->id ?? null;
        }

        // Fallback ke title jika id tidak ditemukan
        $target = $targetId ?? ($i['title'] ?? 'unknown');

        return $i['type'] . '|' . $target;
    }
}
