@extends('layouts.app')
@section('title', 'Ambil Absensi')

@section('content')
<h1 class="h4 mb-3">Ambil Absensi</h1>
<div class="row g-3">
    @forelse ($daftarKelas as $k)
        <div class="col-6 col-lg-4">
            <a class="card card-body text-decoration-none" href="{{ route('absensi.show', $k->id) }}">
                <span class="fs-5 fw-bold">Kelas {{ $k->nama_kelas }}</span>
                <span class="text-muted">{{ $k->siswa_count }} siswa</span>
            </a>
        </div>
    @empty
        <p>Belum ada kelas.</p>
    @endforelse
</div>
@endsection
