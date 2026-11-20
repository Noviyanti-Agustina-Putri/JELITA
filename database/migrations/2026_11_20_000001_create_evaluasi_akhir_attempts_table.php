<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('evaluasi_akhir_attempts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa', 'siswa_id')->cascadeOnDelete();
            $table->string('chapter', 100)->default('IPAS VI Bab 2: Tarik dan Embuskan');
            $table->unsignedSmallInteger('attempt_number');
            $table->json('answers');
            $table->json('question_points');
            $table->unsignedTinyInteger('total_points');
            $table->unsignedTinyInteger('final_score');
            $table->boolean('passed');
            $table->timestamp('submitted_at');
            $table->timestamps();
            $table->unique(['siswa_id', 'chapter', 'attempt_number']);
            $table->index(['passed', 'submitted_at']);
        });
    }

    public function down(): void { Schema::dropIfExists('evaluasi_akhir_attempts'); }
};
