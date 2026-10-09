<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('xp_aktivitas', function (Blueprint $table) {
            $table->string('bagian', 1)->nullable()->after('subtopik');
            $table->unique(['siswa_id', 'bagian', 'aktivitas'], 'xp_aktivitas_bagian_unik');
        });
    }

    public function down(): void
    {
        Schema::table('xp_aktivitas', function (Blueprint $table) {
            $table->dropUnique('xp_aktivitas_bagian_unik');
            $table->dropColumn('bagian');
        });
    }
};
