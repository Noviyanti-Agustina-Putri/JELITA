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
        Schema::create('opsi_kuis', function (Blueprint $table) {
            $table->id('opsi_id');

            $table->foreignId('pertanyaan_id')
                ->constrained('pertanyaan_kuis', 'pertanyaan_id')
                ->onDelete('cascade');

            $table->text('teks_opsi');
            $table->boolean('is_correct')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('opsi_kuis');
    }
};
