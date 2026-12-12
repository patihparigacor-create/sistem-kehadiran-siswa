<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $guru = User::updateOrCreate(
            ['email' => 'guru@sekolah.test'],
            ['name' => 'Guru Piket', 'password' => Hash::make('password123')]
        );

        $kelas = Kelas::updateOrCreate(['nama_kelas' => 'X-1'], ['user_id' => $guru->id]);

        foreach ([['1001', 'Ahmad Fauzi', 'L'], ['1002', 'Siti Rahma', 'P'], ['1003', 'Budi Santoso', 'L']] as [$nis, $nama, $jk]) {
            Siswa::updateOrCreate(['nis' => $nis], ['nama' => $nama, 'jenis_kelamin' => $jk, 'kelas_id' => $kelas->id]);
        }
    }
}
