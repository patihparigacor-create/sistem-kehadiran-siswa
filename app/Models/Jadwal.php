<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    public const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    public const MAPEL = ['Matematika', 'Informatika', 'Bahasa Indonesia', 'Bahasa Inggris', 'IPA', 'IPS', 'PPKn',
        'Pendidikan Agama Islam', 'Seni Budaya', 'PJOK', 'Prakarya', 'Bahasa Arab'];

    protected $table = 'jadwal';
    protected $fillable = ['user_id', 'kelas_id', 'hari', 'mata_pelajaran', 'jam_mulai', 'jam_selesai'];

    public function kelas() { return $this->belongsTo(Kelas::class); }
    public function guru() { return $this->belongsTo(User::class, 'user_id'); }

    public static function namaHariIni(): string
    {
        return [1 => 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'][now('Asia/Jakarta')->dayOfWeekIso];
    }
}
