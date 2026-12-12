@extends('layouts.app')
@section('title', 'Data Kelas')

@section('content')
<h1 class="h4 mb-3">Data Kelas</h1>
@if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

@foreach ($daftarKelas->concat([new \App\Models\Kelas()]) as $k)
<div class="d-flex flex-wrap gap-2 mb-2 align-items-center">
    <form method="POST" class="d-flex flex-wrap gap-2" action="{{ $k->exists ? route('kelas.update', $k->id) : route('kelas.store') }}">
        @csrf
        @if ($k->exists) @method('PUT') @endif
        <input class="form-control w-auto" name="nama_kelas" value="{{ $k->nama_kelas }}" placeholder="Nama kelas baru" required>
        <button class="btn btn-utama">{{ $k->exists ? 'Simpan' : 'Tambah' }}</button>
    </form>
    @if ($k->exists)
        <form method="POST" action="{{ route('kelas.destroy', $k->id) }}" onsubmit="return confirm('Hapus kelas ini?')">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger">Hapus</button>
        </form>
        <span class="text-muted">{{ $k->siswa_count }} siswa</span>
    @endif
</div>
@endforeach
@endsection
