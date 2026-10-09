<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('xp_aktivitas', function (Blueprint $table) {
            $table->id('xp_aktivitas_id');
            $table->foreignId('siswa_id')->constrained('siswa', 'siswa_id')->cascadeOnDelete();
            $table->unsignedTinyInteger('subtopik');
            $table->string('aktivitas', 20);
            $table->unsignedInteger('xp_didapat');
            $table->timestamps();
            $table->unique(['siswa_id', 'subtopik', 'aktivitas'], 'xp_aktivitas_unik');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('xp_aktivitas');
    }
};
