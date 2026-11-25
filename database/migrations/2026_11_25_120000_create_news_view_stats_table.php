<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Per-post, per-hour view counter. news_msts.reader_hit is a lifetime total and cannot
     * tell *when* a post was read; this table powers the dashboard's time-based view trends.
     */
    public function up(): void
    {
        Schema::create('news_view_stats', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('news_mst_id');
            $table->date('view_date');
            $table->unsignedTinyInteger('view_hour');
            $table->unsignedInteger('views')->default(0);

            $table->unique(['news_mst_id', 'view_date', 'view_hour'], 'nvs_post_date_hour_unique');
            $table->index(['view_date', 'view_hour'], 'nvs_date_hour_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news_view_stats');
    }
};
