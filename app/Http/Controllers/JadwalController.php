<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JadwalController extends Controller
{
    public function index()
    {
        $perHari = Jadwal::with('kelas')->where('user_id', auth()->id())->get()
            ->filter(fn ($j) => $j->kelas)
            ->sortBy(fn ($j) => ($j->jam_mulai ?? '99:99').$j->kelas->nama_kelas)
            ->groupBy('hari');

        return view('jadwal.index', ['perHari' => $perHari, 'daftarKelas' => Kelas::orderBy('nama_kelas')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'hari' => ['required', Rule::in(Jadwal::HARI)],
            'mata_pelajaran' => 'required|max:100',
            'kelas_id' => 'required|array|min:1',
            'kelas_id.*' => [Rule::in(Kelas::pluck('id')->all())],
            'jam_mulai' => 'nullable|date_format:H:i',
            'jam_selesai' => 'nullable|date_format:H:i|after:jam_mulai',
        ], ['kelas_id.required' => 'Pilih minimal satu kelas.', 'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.']);

        foreach ($data['kelas_id'] as $kelasId) {
            Jadwal::updateOrCreate(
                ['user_id' => $request->user()->id, 'kelas_id' => $kelasId, 'hari' => $data['hari'], 'mata_pelajaran' => $data['mata_pelajaran']],
                ['jam_mulai' => $data['jam_mulai'] ?? null, 'jam_selesai' => $data['jam_selesai'] ?? null]
            );
        }

        return back()->with('pesan', 'Jadwal tersimpan.');
    }

    public function destroy(Jadwal $jadwal)
    {
        abort_unless($jadwal->user_id === auth()->id(), 403);
        $jadwal->delete();

        return back()->with('pesan', 'Jadwal dihapus.');
    }
}
