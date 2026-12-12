<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    // Guru yang login hanya melihat kelas dan siswanya sendiri
    protected static function booted(): void
    {
        static::addGlobalScope('milik_guru', function ($q) {
            if (auth()->check()) {
                $q->whereHas('kelas');
            }
        });
    }

    protected $table = 'siswa';
    protected $fillable = ['kelas_id', 'nis', 'nama', 'jenis_kelamin', 'foto'];

    public function kelas() { return $this->belongsTo(Kelas::class); }
    public function kehadiran() { return $this->hasMany(Kehadiran::class); }
}
