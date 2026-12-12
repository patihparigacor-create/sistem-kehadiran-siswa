@extends('layouts.app')
@section('title', 'Form Siswa')

@section('content')
<h1 class="h4">{{ $siswa->exists ? 'Ubah' : 'Tambah' }} siswa</h1>
@if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
<form method="POST" enctype="multipart/form-data" style="max-width: 480px"
      action="{{ $siswa->exists ? route('siswa.update', $siswa->id) : route('siswa.store') }}">
    @csrf
    @if ($siswa->exists) @method('PUT') @endif
    <input class="form-control mb-3" name="nis" placeholder="NIS" value="{{ old('nis', $siswa->nis) }}" required>
    <input class="form-control mb-3" name="nama" placeholder="Nama lengkap" value="{{ old('nama', $siswa->nama) }}" required>
    <select class="form-select mb-3" name="jenis_kelamin">
        <option value="L" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) === 'L')>Laki-laki</option>
        <option value="P" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) === 'P')>Perempuan</option>
    </select>
    <select class="form-select mb-3" name="kelas_id">
        @foreach ($daftarKelas as $k)
            <option value="{{ $k->id }}" @selected(old('kelas_id', $siswa->kelas_id) == $k->id)>Kelas {{ $k->nama_kelas }}</option>
        @endforeach
    </select>
    <label class="form-label" for="foto">Foto (jpg/png, maksimal 2 MB)</label>
    <input class="form-control mb-3" type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png">
    <button class="btn btn-utama">Simpan</button>
    <a class="btn-kembali ms-2" href="{{ route('siswa.index') }}" title="Batal dan kembali" aria-label="Batal dan kembali"><i class="bi bi-arrow-left"></i></a>
</form>
@endsection
