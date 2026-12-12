<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        return view('kelas', [
            'daftarKelas' => Kelas::withCount('siswa')->orderBy('nama_kelas')->get(),
        ]);
    }

    public function store(Request $request) { return $this->simpan($request, new Kelas()); }

    public function update(Request $request, Kelas $kelas) { return $this->simpan($request, $kelas); }

    public function destroy(Kelas $kelas)
    {
        if ($kelas->siswa()->exists()) {
            return back()->with('pesan', 'Kelas masih berisi siswa. Pindahkan atau hapus siswanya dulu.');
        }
        $kelas->delete();

        return back()->with('pesan', 'Kelas dihapus.');
    }

    private function simpan(Request $request, Kelas $kelas)
    {
        $data = $request->validate([
            'nama_kelas' => 'required|max:50|unique:kelas,nama_kelas,'.$kelas->id,
        ]);
        $kelas->fill($data + ['user_id' => $request->user()->id])->save();

        return back()->with('pesan', 'Data kelas tersimpan.');
    }
}
