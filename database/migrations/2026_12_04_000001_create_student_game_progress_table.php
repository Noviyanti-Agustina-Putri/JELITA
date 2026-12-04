<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('student_game_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa', 'siswa_id')->cascadeOnDelete();
            $table->string('game', 30);
            $table->json('state');
            $table->timestamps();
            $table->unique(['siswa_id', 'game']);
        });
    }

    public function down(): void { Schema::dropIfExists('student_game_progress'); }
};
