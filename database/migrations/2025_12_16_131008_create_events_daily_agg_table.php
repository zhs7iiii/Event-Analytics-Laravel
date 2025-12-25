<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('events_daily_agg', function (Blueprint $table) {
            $table->date('date');
            $table->string('event_name');
            $table->unsignedBigInteger('count')->default(0);
            $table->timestamps();
            $table->unique(['date', 'event_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events_daily_agg');
    }
};
