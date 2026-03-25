<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('player_name');
            $table->unsignedInteger('total_rounds')->default(3);
            $table->unsignedInteger('current_round')->default(1);
            $table->unsignedInteger('correct_answers')->default(0);
            $table->boolean('is_finished')->default(false);
            $table->json('current_question')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
