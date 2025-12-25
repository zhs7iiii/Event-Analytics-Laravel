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
        Schema::table('events_daily_agg', function (Blueprint $table) {
            $table->renameColumn('count' , 'event_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events_daily_agg', function (Blueprint $table) {
            $table->renameColumn('event_count','count');
        });
    }
};
