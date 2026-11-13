<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'siswa_id';
    protected $fillable = ['nisn', 'nama', 'kelas_id', 'kode_masuk', 'password'];

    protected $hidden = ['password', 'kode_masuk'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'kelas_id');
    }
}
