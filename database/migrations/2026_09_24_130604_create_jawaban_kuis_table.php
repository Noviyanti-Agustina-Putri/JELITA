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
        Schema::create('jawaban_kuis', function (Blueprint $table) {
            $table->id('jawaban_id');

            $table->foreignId('percobaan_id')
                ->constrained('percobaan_kuis', 'percobaan_id')
                ->onDelete('cascade');

            $table->foreignId('pertanyaan_id')
                ->constrained('pertanyaan_kuis', 'pertanyaan_id')
                ->onDelete('cascade');

            $table->foreignId('opsi_id')
                ->nullable()
                ->constrained('opsi_kuis', 'opsi_id')
                ->onDelete('cascade');

            $table->boolean('is_correct')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jawaban_kuis');
    }
};
