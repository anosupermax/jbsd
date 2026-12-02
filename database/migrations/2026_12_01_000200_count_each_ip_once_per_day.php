<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('page_visits')
            ->orderBy('id')
            ->get(['id', 'visitor_hash', 'visited_on'])
            ->groupBy(fn (object $visit) => $visit->visitor_hash.'|'.$visit->visited_on)
            ->each(function ($visits) {
                $duplicates = $visits->pluck('id')->slice(1)->values();

                if ($duplicates->isNotEmpty()) {
                    DB::table('page_visits')->whereIn('id', $duplicates->all())->delete();
                }
            });

        Schema::table('page_visits', function (Blueprint $table) {
            $table->unique(['visitor_hash', 'visited_on']);
        });
    }

    public function down(): void
    {
        Schema::table('page_visits', function (Blueprint $table) {
            $table->dropUnique(['visitor_hash', 'visited_on']);
        });
    }
};
