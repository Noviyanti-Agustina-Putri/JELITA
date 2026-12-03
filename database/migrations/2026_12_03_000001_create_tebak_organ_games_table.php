<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('tebak_organ_games', function (Blueprint $table) { $table->id(); $table->foreignId('siswa_id')->unique()->constrained('siswa', 'siswa_id')->cascadeOnDelete(); $table->json('state'); $table->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('tebak_organ_games'); }
};
