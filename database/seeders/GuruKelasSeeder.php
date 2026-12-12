<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;

class GuruKelasSeeder extends Seeder
{
    public function run(): void
    {
        $nama = [
            'L' => explode(' ', 'Adi Agus Aldi Andi Arif Bagas Bayu Bima Dafa Dani Dimas Eko Fajar Farel Galih Gilang Hadi Hafiz Haikal Ilham Irfan Joko Kevin Lutfi Raka Rafi Rehan Rendi Reza Rian Rizki Satria Surya Tegar Wahyu Yoga Yusuf Zaki Akbar Alif Arya Danu Fauzan Gibran Iqbal Naufal Raihan Rangga Vino Zidan'),
            'P' => explode(' ', 'Aisyah Alya Amel Anisa Aulia Ayu Bella Bunga Cantika Citra Dewi Dinda Elsa Fitri Gita Hana Indah Intan Jihan Kirana Laras Lestari Maya Mila Nadia Nabila Naila Nisa Putri Rani Rara Ratna Salma Sari Sinta Tiara Vina Wulan Yuni Zahra Azizah Cahya Diah Farah Kayla Keisha Nayla Rahma Syifa Tari'),
        ];

        foreach (['Fatih' => 7, 'Fakhri' => 8] as $namaGuru => $tingkat) {
            $guru = User::where('name', $namaGuru)->first();
            if (! $guru) {
                $this->command->warn("Akun $namaGuru belum ada. Daftarkan dulu, lalu jalankan seeder ini lagi.");
            }

            foreach (range(1, 5) as $i) {
                $kelas = Kelas::firstOrCreate(['nama_kelas' => "$tingkat.$i"]);
                if ($guru) {
                    $kelas->update(['user_id' => $guru->id]);
                }

                // Ganti nama contoh yang lama (ID dan riwayat absen tetap)
                foreach ($kelas->siswa()->get() as $s) {
                    if (str_starts_with($s->nama, 'Siswa ') || in_array($s->nama, ['Ahmad Fauzi', 'Siti Rahma', 'Budi Santoso'])) {
                        $s->update(['nama' => array_shift($nama[$s->jenis_kelamin])]);
                    }
                }

                // Lengkapi sampai 10 siswa
                for ($n = 1; $kelas->siswa()->count() < 10; $n++) {
                    $nis = sprintf('%d%d%02d', $tingkat, $i, $n);
                    if (Siswa::where('nis', $nis)->exists()) {
                        continue;
                    }
                    $jk = $n % 2 ? 'L' : 'P';
                    Siswa::create(['nis' => $nis, 'nama' => array_shift($nama[$jk]), 'jenis_kelamin' => $jk, 'kelas_id' => $kelas->id]);
                }
            }
        }
    }
}
