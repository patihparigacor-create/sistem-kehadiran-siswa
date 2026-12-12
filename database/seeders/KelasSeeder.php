<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        // Kelas contoh X-1 diubah menjadi 7.1, siswanya tetap ada
        if (! Kelas::where('nama_kelas', '7.1')->exists()) {
            Kelas::where('nama_kelas', 'X-1')->update(['nama_kelas' => '7.1']);
        }

        foreach (range(1, 5) as $i) {
            $kelas = Kelas::firstOrCreate(['nama_kelas' => "7.$i"]);

            // Siswa contoh hanya untuk kelas yang masih kosong
            if ($kelas->siswa()->exists()) {
                continue;
            }

            foreach (range(1, 5) as $n) {
                Siswa::firstOrCreate(['nis' => "7{$i}0{$n}"], [
                    'kelas_id' => $kelas->id,
                    'nama' => "Siswa $n Kelas 7.$i",
                    'jenis_kelamin' => $n % 2 ? 'L' : 'P',
                ]);
            }
        }
    }
}
