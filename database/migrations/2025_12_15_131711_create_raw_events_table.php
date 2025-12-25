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
        Schema::create('raw_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_name');
            $table->string('user_id');
            $table->json('properties')->nullable();
            $table->timestamp('occurred_at')->index();
            $table->string('hash')->unique();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('raw_events');
    }
};
