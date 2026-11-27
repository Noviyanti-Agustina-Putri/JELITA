<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('breath_hunter_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->unique()->constrained('siswa', 'siswa_id')->cascadeOnDelete();
            $table->json('evidence')->nullable();
            $table->json('completed_levels')->nullable();
            $table->unsignedTinyInteger('current_level')->default(0);
            $table->unsignedInteger('score')->default(0);
            $table->unsignedInteger('xp_earned')->default(0);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('breath_hunter_progress');
    }
};
