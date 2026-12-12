<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Kelas;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index()
    {
        return view('pilih-kelas', ['daftarKelas' => Kelas::withCount('siswa')->orderBy('nama_kelas')->get()]);
    }

    public function rekap(Request $request)
    {
        return view('rekap', $this->dataRekap($request));
    }

    // PDF landscape tampil langsung di tab browser. ?semua=1 = semua kelas
    public function rekapPdf(Request $request)
    {
        $data = $this->dataRekap($request);
        abort_unless($data['kelas'], 404, 'Belum ada kelas.');

        $daftar = $request->boolean('semua') ? $data['daftarKelas'] : collect([$data['kelas']]);
        $bagian = $daftar->map(fn ($k) => ['kelas' => $k] + $this->susunRekap($k, $data['blok']));

        return Pdf::loadView('rekap-pdf', [
            'bagian' => $bagian,
            'guru' => $request->user()->name,
            'mapel' => $request->user()->mata_pelajaran ?: '-',
            'dicetak' => now('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i'),
        ])->setPaper('a4', 'landscape')->stream('rekap-kehadiran-pertemuan.pdf');
    }

    private function dataRekap(Request $request): array
    {
        $request->validate(['kelas_id' => 'nullable|exists:kelas,id', 'blok' => 'nullable|integer|min:1']);
        $daftarKelas = Kelas::orderBy('nama_kelas')->get();
        $kelas = $daftarKelas->firstWhere('id', (int) $request->query('kelas_id')) ?? $daftarKelas->first();

        return ['daftarKelas' => $daftarKelas, 'kelas' => $kelas] + $this->susunRekap($kelas, (int) $request->query('blok', 1));
    }

    // 20 pertemuan = 20 tanggal absen berurutan dari yang paling awal; blok 1 = pertemuan 1-20, blok 2 = 21-40, dst.
    private function susunRekap(?Kelas $kelas, int $blok): array
    {
        $siswa = $kelas ? $kelas->siswa()->orderBy('nama')->get() : collect();
        $ids = $siswa->pluck('id');

        $semuaTanggal = Kehadiran::whereIn('siswa_id', $ids)->select('tanggal')->distinct()->orderBy('tanggal')
            ->pluck('tanggal')->map(fn ($t) => substr((string) $t, 0, 10))->values();
        $jumlahBlok = max(1, (int) ceil($semuaTanggal->count() / 20));
        $blok = min(max($blok, 1), $jumlahBlok);

        $tanggal = array_pad($semuaTanggal->slice(($blok - 1) * 20, 20)->values()->all(), 20, null);

        $peta = [];
        foreach (Kehadiran::whereIn('siswa_id', $ids)->whereIn('tanggal', array_filter($tanggal))->get() as $k) {
            $peta[$k->siswa_id][substr((string) $k->tanggal, 0, 10)] = $k->status;
        }

        return ['siswa' => $siswa, 'tanggal' => $tanggal, 'peta' => $peta, 'blok' => $blok,
            'jumlahBlok' => $jumlahBlok, 'totalPertemuan' => $semuaTanggal->count()];
    }

    public function show(Request $request, Kelas $kelas)
    {
        $request->validate(['tanggal' => 'nullable|date_format:Y-m-d|before_or_equal:today']);
        $tanggal = $request->query('tanggal') ?: today()->toDateString();

        $siswa = $kelas->siswa()->orderBy('nama')->get();
        $absen = Kehadiran::whereIn('siswa_id', $siswa->pluck('id'))
            ->whereDate('tanggal', $tanggal)->get()->keyBy('siswa_id');

        return view('absensi', compact('kelas', 'tanggal', 'siswa', 'absen'));
    }

    public function store(Request $request, Kelas $kelas)
    {
        $data = $request->validate([
            'tanggal' => 'required|date_format:Y-m-d|before_or_equal:today',
            'status' => 'required|array',
            'status.*' => 'in:hadir,sakit,izin,alpa',
        ]);

        $sudahAda = Kehadiran::whereIn('siswa_id', $kelas->siswa->pluck('id'))->whereDate('tanggal', $data['tanggal'])->exists();
        if ($sudahAda && ! $request->boolean('ubah')) {
            return back()->withErrors(['tanggal' => 'Absen tanggal ini sudah tersimpan. Klik Update dulu untuk mengubahnya.']);
        }

        foreach ($kelas->siswa as $siswa) {
            if (isset($data['status'][$siswa->id])) {
                Kehadiran::updateOrCreate(
                    ['siswa_id' => $siswa->id, 'tanggal' => $data['tanggal']],
                    ['status' => $data['status'][$siswa->id], 'user_id' => $request->user()->id]
                );
            }
        }

        return redirect()->route('absensi.show', ['kelas' => $kelas->id, 'tanggal' => $data['tanggal']])
            ->with('sukses', "Absen kelas {$kelas->nama_kelas} ".($sudahAda ? 'diperbarui.' : 'tersimpan.'));
    }
}
