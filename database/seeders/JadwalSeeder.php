<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $guru = User::where('name', 'Fatih')->first();
        if (! $guru) {
            $this->command->warn('Akun Fatih belum ada.');
            return;
        }

        // Kelas 7.6 (dibuat jika belum ada) dengan 10 siswa
        $kelas76 = Kelas::firstOrCreate(['nama_kelas' => '7.6']);
        $kelas76->update(['user_id' => $guru->id]);
        $nama = ['L' => ['Bintang', 'Cakra', 'Erlan', 'Fikri', 'Gani'], 'P' => ['Dewanti', 'Ervina', 'Fitria', 'Gendis', 'Hesti']];
        for ($n = 1; $kelas76->siswa()->count() < 10; $n++) {
            $nis = sprintf('76%02d', $n);
            if (Siswa::where('nis', $nis)->exists()) {
                continue;
            }
            $jk = $n % 2 ? 'L' : 'P';
            Siswa::create(['nis' => $nis, 'nama' => array_shift($nama[$jk]) ?? "Siswa$n", 'jenis_kelamin' => $jk, 'kelas_id' => $kelas76->id]);
        }

        $jadwal = ['Senin' => ['7.1', '7.6'], 'Selasa' => ['7.2', '7.3'], 'Rabu' => ['7.5'], 'Kamis' => ['7.4']];
        foreach ($jadwal as $hari => $daftar) {
            foreach ($daftar as $namaKelas) {
                if ($kelas = Kelas::where('nama_kelas', $namaKelas)->first()) {
                    Jadwal::firstOrCreate(['user_id' => $guru->id, 'kelas_id' => $kelas->id, 'hari' => $hari, 'mata_pelajaran' => 'Matematika']);
                }
            }
        }
    }
}
