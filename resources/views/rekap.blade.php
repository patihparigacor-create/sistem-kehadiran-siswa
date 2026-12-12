@extends('layouts.app')
@section('title', 'Rekap Absensi')

@section('content')
<h1 class="h4 mb-3">Rekap Absensi</h1>

@if (! $kelas)
    <p>Belum ada kelas. Tambahkan dulu di menu <a href="{{ route('kelas.index') }}">Data Kelas</a>.</p>
@else
<form method="GET" class="d-flex flex-wrap gap-2 mb-3">
    <select name="kelas_id" class="form-select w-auto" aria-label="Kelas" onchange="this.form.submit()">
        @foreach ($daftarKelas as $k)
            <option value="{{ $k->id }}" @selected($kelas->id === $k->id)>Kelas {{ $k->nama_kelas }}</option>
        @endforeach
    </select>
    <select name="blok" class="form-select w-auto" aria-label="Pertemuan" onchange="this.form.submit()">
        @foreach (range(1, $jumlahBlok) as $b)
            <option value="{{ $b }}" @selected($blok === $b)>Pertemuan {{ ($b - 1) * 20 + 1 }}&ndash;{{ $b * 20 }}</option>
        @endforeach
    </select>
    <div class="ms-md-auto d-flex flex-wrap gap-2">
        <a class="btn btn-utama" target="_blank" rel="noopener" href="{{ route('rekap.pdf', ['kelas_id' => $kelas->id, 'blok' => $blok]) }}"><i class="bi bi-file-earmark-pdf"></i> PDF kelas ini</a>
        <a class="btn btn-outline-secondary" target="_blank" rel="noopener" href="{{ route('rekap.pdf', ['kelas_id' => $kelas->id, 'blok' => $blok, 'semua' => 1]) }}"><i class="bi bi-files"></i> PDF semua kelas</a>
    </div>
</form>

@if ($totalPertemuan === 0)
    <div class="alert">Belum ada absen yang tersimpan untuk kelas ini. Ambil absensi dulu di menu <a href="{{ route('absensi.index') }}">Ambil Absensi</a>.</div>
@endif

<div class="table-responsive">
    @include('partials.rekap-tabel')
</div>

<div class="legenda">
    <strong>Keterangan:</strong>
    <span><b class="l-H">H</b> = Hadir (masuk)</span>
    <span><b class="l-S">S</b> = Sakit</span>
    <span><b class="l-I">I</b> = Izin</span>
    <span><b class="l-A">A</b> = Alpa</span>
    <span>Kolom kosong = belum ada absen</span>
</div>
<p class="text-muted small mt-2">Setiap kolom adalah satu pertemuan (satu tanggal absen), tanggalnya ada di bawah nomor pertemuan. Kolom Jumlah menghitung H, S, I, dan A pada 20 pertemuan yang tampil.</p>
@endif
@endsection
