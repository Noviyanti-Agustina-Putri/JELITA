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
        Schema::create('xp_siswa', function (Blueprint $table) {
            $table->id('xp_id');

            $table->foreignId('siswa_id')
                ->unique()
                ->constrained('siswa', 'siswa_id')
                ->onDelete('cascade');

            $table->integer('total_xp')->default(0);
            $table->integer('level')->default(1);
            $table->timestamps();    
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('xp_siswa');
    }
};
