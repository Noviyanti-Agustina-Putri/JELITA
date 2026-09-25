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
        Schema::create('jawaban_latihan', function (Blueprint $table) {
            $table->id('jawaban_latihan_id');

            $table->foreignId('latihan_id')
                ->constrained('latihan', 'latihan_id')
                ->onDelete('cascade');

            $table->foreignId('siswa_id')
                ->constrained('siswa', 'siswa_id')
                ->onDelete('cascade');

            $table->string('kode_jawaban', 50);
            $table->text('hasil_output')->nullable();

            $table->enum('status', [
                'benar',
                'salah'
            ]);

            $table->integer('nilai')->default(0);
            $table->timestamp('dikerjakan_pada')->nullable();
                    
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jawaban_latihan');
    }
};
