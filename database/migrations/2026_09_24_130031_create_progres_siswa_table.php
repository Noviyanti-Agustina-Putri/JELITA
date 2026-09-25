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
        Schema::create('progres_siswa', function (Blueprint $table) {
            $table->id('progres_id');
            
            $table->foreignId('siswa_id')
                ->constrained('siswa', 'siswa_id')
                ->onDelete('cascade');

            $table->foreignId('materi_id')
                ->constrained('materi', 'materi_id')
                ->onDelete('cascade');

            $table->enum('status', [
                'belum',
                'sedang',
                'selesai'
            ])->default('belum');
            
            $table->timestamp('diselesaikan_pada')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('progres_siswa');
    }
};
