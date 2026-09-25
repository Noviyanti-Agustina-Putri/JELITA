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
        Schema::create('materi', function (Blueprint $table) {
            $table->id('materi_id');

            $table->foreignId('topik_id')
                ->constrained('topik', 'topik_id')
                ->onDelete('cascade');

            $table->string('judul', 150);
            $table->longText('konten');
            $table->integer('urutan_materi');

            $table->enum('jenis_materi', [
                'materi',
                'animasi',
                'game'
            ]);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materi');
    }
};