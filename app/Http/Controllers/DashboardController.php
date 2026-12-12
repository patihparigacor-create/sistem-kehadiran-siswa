<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Kehadiran;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = Kehadiran::whereHas('siswa')->whereDate('tanggal', today())->get()->countBy('status');

        return view('dashboard', [
            'totalKelas' => Kelas::count(),
            'totalSiswa' => Siswa::count(),
            'hariIni' => $hariIni,
            'jadwalHariIni' => Jadwal::with('kelas')->where('user_id', auth()->id())->where('hari', Jadwal::namaHariIni())
                ->orderBy('jam_mulai')->get()->filter(fn ($j) => $j->kelas),
            'daftarKelas' => $this->daftarKelasHariIni(),
            'grafik' => $this->grafikTotal(),
        ]);
    }

    // Total absen H/S/I/A dan jumlah pertemuan per kelas, dari semua pertemuan yang sudah tersimpan
    private function grafikTotal(): array
    {
        $grafik = [];
        $dasar = DB::table('kehadiran')->join('siswa', 'siswa.id', '=', 'kehadiran.siswa_id')->whereIn('siswa.kelas_id', Kelas::pluck('id'));

        foreach ((clone $dasar)->selectRaw('siswa.kelas_id, kehadiran.status, count(*) as total')->groupBy('siswa.kelas_id', 'kehadiran.status')->get() as $r) {
            $grafik[$r->kelas_id][$r->status] = (int) $r->total;
        }
        foreach ($dasar->selectRaw('siswa.kelas_id, count(distinct kehadiran.tanggal) as pertemuan')->groupBy('siswa.kelas_id')->get() as $r) {
            $grafik[$r->kelas_id]['pertemuan'] = (int) $r->pertemuan;
        }

        return $grafik;
    }

    // Jumlah siswa dan rincian absen hari ini per kelas (untuk grafik)
    private function daftarKelasHariIni()
    {
        $hariIni = fn ($k) => $k->whereDate('tanggal', today());
        $hitung = ['siswa', 'siswa as sudah_absen_count' => fn ($q) => $q->whereHas('kehadiran', $hariIni)];
        foreach (['hadir', 'sakit', 'izin', 'alpa'] as $status) {
            $hitung["siswa as {$status}_count"] = fn ($q) => $q->whereHas('kehadiran', fn ($k) => $hariIni($k)->where('status', $status));
        }

        return Kelas::withCount($hitung)->orderBy('nama_kelas')->get();
    }
}
