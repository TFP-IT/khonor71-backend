<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class NewsViewRecorder
{
    /**
     * Count one view of a post in the current hour bucket (atomic upsert).
     * Never throws: a stats failure must not break the article page.
     */
    public static function record(int $newsMstId): void
    {
        try {
            $now = now();
            DB::statement(
                'INSERT INTO news_view_stats (news_mst_id, view_date, view_hour, views) VALUES (?, ?, ?, 1)
                 ON DUPLICATE KEY UPDATE views = views + 1',
                [$newsMstId, $now->toDateString(), (int) $now->format('G')]
            );
        } catch (\Throwable $e) {
            Log::warning('News view stat not recorded: ' . $e->getMessage());
        }
    }
}
