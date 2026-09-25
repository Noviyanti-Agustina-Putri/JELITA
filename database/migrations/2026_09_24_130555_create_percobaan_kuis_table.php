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
        Schema::create('percobaan_kuis', function (Blueprint $table) {
            $table->id('percobaan_id');

            $table->foreignId('kuis_id')
                ->constrained('kuis', 'kuis_id')
                ->onDelete('cascade');

            $table->foreignId('siswa_id')
                ->constrained('siswa', 'siswa_id')
                ->onDelete('cascade');

            $table->integer('nilai')->default(0);
            $table->timestamp('dimulai_pada')->nullable();
            $table->timestamp('selesai_pada')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('percobaan_kuis');
    }
};
