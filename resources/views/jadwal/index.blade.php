@extends('layouts.app')
@section('title', 'Jadwal Mengajar')

@section('content')
<h1 class="h4 mb-4">Jadwal Mengajar</h1>
@if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

<div class="card card-body mb-4">
    <h2 class="h5 mb-3">Tambah jadwal</h2>
    @if ($daftarKelas->isEmpty())
        <p class="mb-0">Belum ada kelas. Tambahkan dulu di menu <a href="{{ route('kelas.index') }}">Data Kelas</a>.</p>
    @else
    <form method="POST" action="{{ route('jadwal.store') }}">
        @csrf
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label" for="hari">Hari</label>
                <select class="form-select" id="hari" name="hari">
                    @foreach (\App\Models\Jadwal::HARI as $h) <option value="{{ $h }}" @selected(old('hari') === $h)>{{ $h }}</option> @endforeach
                </select>
            </div>
            <div class="col-md-8">
                <label class="form-label" for="mapel">Mata pelajaran</label>
                <input class="form-control" id="mapel" name="mata_pelajaran" value="{{ old('mata_pelajaran', auth()->user()->mata_pelajaran) }}" placeholder="Contoh: Matematika" required>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label" for="mulai">Jam mulai (opsional)</label>
                <input class="form-control" type="time" id="mulai" name="jam_mulai" value="{{ old('jam_mulai') }}">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label" for="selesai">Jam selesai (opsional)</label>
                <input class="form-control" type="time" id="selesai" name="jam_selesai" value="{{ old('jam_selesai') }}">
            </div>
        </div>
        <div class="form-label">Kelas (boleh pilih lebih dari satu)</div>
        <div class="mb-3">
            @foreach ($daftarKelas as $k)
                <label class="chip"><input type="checkbox" name="kelas_id[]" value="{{ $k->id }}" @checked(in_array($k->id, old('kelas_id', [])))><span>{{ $k->nama_kelas }}</span></label>
            @endforeach
        </div>
        <button class="btn btn-utama">Simpan jadwal</button>
    </form>
    @endif
</div>

<div class="row g-3">
    @foreach (\App\Models\Jadwal::HARI as $hari)
    <div class="col-lg-6">
        <div class="card card-body h-100">
            <h2 class="h5 mb-2">{{ $hari }} @if ($hari === \App\Models\Jadwal::namaHariIni()) <span class="lencana ms-2">Hari ini</span> @endif</h2>
            @forelse ($perHari[$hari] ?? [] as $j)
                <div class="jadwal-item">
                    <div>
                        <strong>{{ $j->mata_pelajaran }}</strong> &middot; Kelas {{ $j->kelas->nama_kelas }}
                        @if ($j->jam_mulai)<br><small class="text-muted">{{ substr($j->jam_mulai, 0, 5) }}@if ($j->jam_selesai) &ndash; {{ substr($j->jam_selesai, 0, 5) }}@endif</small>@endif
                    </div>
                    <div class="text-nowrap">
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('absensi.show', $j->kelas_id) }}">Absen</a>
                        <form class="d-inline" method="POST" action="{{ route('jadwal.destroy', $j->id) }}" onsubmit="return confirm('Hapus jadwal ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" aria-label="Hapus jadwal"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-muted mb-0">Tidak ada jadwal.</p>
            @endforelse
        </div>
    </div>
    @endforeach
</div>
@endsection
