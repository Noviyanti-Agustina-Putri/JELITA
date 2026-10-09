<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['5A' => '6A', '5B' => '6B'] as $oldName => $newName) {
            $oldClass = DB::table('kelas')->where('nama_kelas', $oldName)->first();
            if (!$oldClass) {
                continue;
            }

            $newClass = DB::table('kelas')->where('nama_kelas', $newName)->first();
            if ($newClass) {
                DB::table('siswa')->where('kelas_id', $oldClass->kelas_id)
                    ->update(['kelas_id' => $newClass->kelas_id]);
                DB::table('kelas')->where('kelas_id', $oldClass->kelas_id)->delete();
                continue;
            }

            DB::table('kelas')->where('kelas_id', $oldClass->kelas_id)->update([
                'nama_kelas' => $newName,
                'kode_masuk' => str_replace('5', '6', $oldClass->kode_masuk),
            ]);
        }
    }

    public function down(): void
    {
        foreach (['6A' => '5A', '6B' => '5B'] as $newName => $oldName) {
            DB::table('kelas')->where('nama_kelas', $newName)->update([
                'nama_kelas' => $oldName,
                'kode_masuk' => str_replace('6', '5', DB::table('kelas')->where('nama_kelas', $newName)->value('kode_masuk') ?? ''),
            ]);
        }
    }
};
