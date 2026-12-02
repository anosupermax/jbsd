<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_visits', function (Blueprint $table) {
            $table->id();
            $table->char('visitor_hash', 64);
            $table->date('visited_on')->index();
            $table->timestamps();

            $table->unique(['visitor_hash', 'visited_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_visits');
    }
};
