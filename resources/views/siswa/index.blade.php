@extends('layouts.app')
@section('title', 'Data Siswa')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h4">Data Siswa</h1>
    <a class="btn btn-utama" href="{{ route('siswa.create') }}">Tambah siswa</a>
</div>
<div class="d-flex flex-wrap gap-2 mb-3">
    <a class="btn btn-utama" target="_blank" rel="noopener" href="{{ route('siswa.export.filtered', request()->query()) }}"><i class="bi bi-file-earmark-pdf"></i> PDF hasil filter</a>
    <a class="btn btn-outline-secondary" target="_blank" rel="noopener" href="{{ route('siswa.export.all') }}"><i class="bi bi-files"></i> PDF seluruh siswa</a>
</div>
<form method="GET" class="d-flex flex-wrap gap-2 mb-3">
    <input class="form-control w-auto" name="cari" value="{{ request('cari') }}" placeholder="Cari nama atau NIS">
    <select class="form-select w-auto" name="kelas_id" onchange="this.form.submit()">
        <option value="">Semua kelas</option>
        @foreach ($daftarKelas as $k)
            <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>Kelas {{ $k->nama_kelas }}</option>
        @endforeach
    </select>
    <button class="btn btn-utama">Cari</button>
</form>
<div class="table-responsive">
    <table class="table bg-white align-middle">
        <thead><tr><th>Foto</th><th>NIS</th><th>Nama</th><th>L/P</th><th>Kelas</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($siswa as $s)
            <tr>
                <td>@if ($s->foto) <img src="{{ asset('storage/'.$s->foto) }}" alt="Foto {{ $s->nama }}" width="40" height="40" class="rounded" style="object-fit: cover"> @else - @endif</td>
                <td>{{ $s->nis }}</td><td>{{ $s->nama }}</td><td>{{ $s->jenis_kelamin }}</td><td>{{ $s->kelas->nama_kelas }}</td>
                <td class="text-nowrap">
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('siswa.edit', $s->id) }}">Ubah</a>
                    <form class="d-inline" method="POST" action="{{ route('siswa.destroy', $s->id) }}" onsubmit="return confirm('Hapus siswa ini beserta riwayat absennya?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Siswa tidak ditemukan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $siswa->links('pagination::bootstrap-5') }}
@endsection
