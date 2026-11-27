<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('breath_ladder_games', function (Blueprint $table): void {
            $table->bigIncrements('game_id');
            $table->foreignId('siswa_id')->constrained('siswa', 'siswa_id')->cascadeOnDelete();
            $table->enum('mode', ['solo', 'multiplayer']);
            $table->enum('status', ['active', 'completed'])->default('active');
            $table->json('state');
            $table->json('report')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['siswa_id', 'status', 'updated_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('breath_ladder_games');
    }
};
