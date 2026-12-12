<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    // Guru yang login hanya melihat kelas dan siswanya sendiri
    protected static function booted(): void
    {
        static::addGlobalScope('milik_guru', function ($q) {
            if (auth()->check()) {
                $q->where('kelas.user_id', auth()->id());
            }
        });
    }

    protected $table = 'kelas';
    protected $fillable = ['nama_kelas', 'user_id'];

    public function siswa() { return $this->hasMany(Siswa::class); }
    public function waliKelas() { return $this->belongsTo(User::class, 'user_id'); }
}
