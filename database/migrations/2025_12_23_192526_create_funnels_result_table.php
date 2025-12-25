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
        Schema::create('funnels_result', function (Blueprint $table) {
            $table->string('funnel');
            $table->date('date');
            $table->string('step');
            $table->unsignedBigInteger('user');
            $table->timestamps();
            $table->unique(['funnel','step','date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('funnels_result');
    }
};
