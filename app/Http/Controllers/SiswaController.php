<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $siswa = $this->filter($request)->orderBy('nis')->paginate(10)->withQueryString();

        return view('siswa.index', ['siswa' => $siswa, 'daftarKelas' => Kelas::orderBy('nama_kelas')->get()]);
    }

    // Pencarian dan filter kelas dipakai bersama oleh halaman web dan PDF
    private function filter(Request $request)
    {
        return Siswa::with('kelas')
            ->when($request->cari, fn ($q, $cari) => $q->where(fn ($w) =>
                $w->where('nama', 'like', "%$cari%")->orWhere('nis', 'like', "%$cari%")))
            ->when($request->kelas_id, fn ($q, $id) => $q->where('kelas_id', $id));
    }

    public function exportFiltered(Request $request)
    {
        $keterangan = 'Hasil pencarian/filter';
        if ($request->filled('cari')) $keterangan .= ' - kata kunci "'.$request->cari.'"';
        if ($request->filled('kelas_id') && $kelas = Kelas::find($request->kelas_id)) $keterangan .= ' - kelas '.$kelas->nama_kelas;

        return $this->pdf($this->filter($request)->orderBy('nama')->get(), $keterangan, 'data-siswa-filter.pdf');
    }

    public function exportAll()
    {
        return $this->pdf(Siswa::with('kelas')->orderBy('nama')->get(), 'Seluruh data siswa', 'seluruh-data-siswa.pdf');
    }

    private function pdf($siswa, string $keterangan, string $nama)
    {
        return Pdf::loadView('siswa.pdf', [
            'siswa' => $siswa, 'keterangan' => $keterangan, 'guru' => auth()->user()->name,
            'dicetak' => now('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i'),
        ])->setPaper('a4')->stream($nama);
    }

    public function create() { return $this->form(new Siswa()); }

    public function edit(Siswa $siswa) { return $this->form($siswa); }

    public function store(Request $request) { return $this->simpan($request, new Siswa()); }

    public function update(Request $request, Siswa $siswa) { return $this->simpan($request, $siswa); }

    public function destroy(Siswa $siswa)
    {
        if ($siswa->foto) Storage::disk('public')->delete($siswa->foto);
        $siswa->delete();

        return back()->with('pesan', 'Siswa dihapus.');
    }

    private function form(Siswa $siswa)
    {
        return view('siswa.form', ['siswa' => $siswa, 'daftarKelas' => Kelas::orderBy('nama_kelas')->get()]);
    }

    private function simpan(Request $request, Siswa $siswa)
    {
        $data = $request->validate([
            'nis' => 'required|max:20|unique:siswa,nis,'.$siswa->id,
            'nama' => 'required|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'kelas_id' => ['required', \Illuminate\Validation\Rule::in(Kelas::pluck('id')->all())],
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($siswa->foto) Storage::disk('public')->delete($siswa->foto);
            $data['foto'] = $request->file('foto')->store('foto', 'public');
        }

        $siswa->fill($data)->save();

        return redirect()->route('siswa.index')->with('pesan', 'Data siswa tersimpan.');
    }
}
