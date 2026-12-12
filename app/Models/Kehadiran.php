<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kehadiran extends Model
{
    protected $table = 'kehadiran';
    protected $fillable = ['siswa_id', 'user_id', 'tanggal', 'status', 'keterangan', 'bukti'];

    public function siswa() { return $this->belongsTo(Siswa::class); }
    public function pencatat() { return $this->belongsTo(User::class, 'user_id'); }
}
