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
        Schema::create('latihan', function (Blueprint $table) {
            $table->id('latihan_id');

            $table->foreignId('materi_id')
                ->constrained('materi', 'materi_id')
                ->onDelete('cascade');

            $table->string('judul', 150);
            $table->text('instruksi');
            $table->string('kode_mulai', 50)->nullable();
            $table->text('output_diharapkan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('latihan');
    }
};
