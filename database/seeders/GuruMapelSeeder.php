<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Database\Seeder;

class GuruMapelSeeder extends Seeder
{
    public function run(): void
    {
        User::where('name', 'Fatih')->update(['mata_pelajaran' => 'Matematika']);

        $fakhri = User::where('name', 'Fakhri')->first();
        if (! $fakhri) {
            $this->command->warn('Akun Fakhri belum ada.');
            return;
        }
        $fakhri->forceFill(['mata_pelajaran' => 'Informatika'])->save();

        // Jadwal Informatika untuk kelas 8 milik Fakhri: [hari, kelas, mulai, selesai]
        $jadwal = [
            ['Senin', '8.1', '07:30', '09:00'], ['Senin', '8.2', '09:15', '10:45'],
            ['Selasa', '8.3', '07:30', '09:00'], ['Rabu', '8.4', '10:00', '11:30'],
            ['Kamis', '8.5', '07:30', '09:00'],
            ['Jumat', '8.1', '08:00', '09:30'], ['Jumat', '8.2', '09:45', '11:15'],
        ];
        foreach ($jadwal as [$hari, $namaKelas, $mulai, $selesai]) {
            $kelas = Kelas::where('nama_kelas', $namaKelas)->where('user_id', $fakhri->id)->first();
            if ($kelas) {
                Jadwal::updateOrCreate(
                    ['user_id' => $fakhri->id, 'kelas_id' => $kelas->id, 'hari' => $hari, 'mata_pelajaran' => 'Informatika'],
                    ['jam_mulai' => $mulai, 'jam_selesai' => $selesai]
                );
            }
        }
    }
}
