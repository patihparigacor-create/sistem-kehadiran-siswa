@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@php
    $jam = now('Asia/Jakarta')->hour;
    $sapa = $jam < 11 ? 'pagi' : ($jam < 15 ? 'siang' : ($jam < 18 ? 'sore' : 'malam'));
    $sudah = $daftarKelas->sum('sudah_absen_count');
    $persen = $totalSiswa ? round($sudah / $totalSiswa * 100) : 0;
@endphp

<section class="hero">
    <i class="bi bi-book-half dekor buku"></i><i class="bi bi-pencil-fill dekor pensil"></i>
    <div>
        <h1>Selamat {{ $sapa }}, {{ auth()->user()->name }}</h1>
        <p>@if (auth()->user()->mata_pelajaran) Guru {{ auth()->user()->mata_pelajaran }} &middot; @endif{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }} &middot; {{ $totalKelas }} kelas &middot; {{ $totalSiswa }} siswa</p>
        <a class="btn btn-light" href="{{ route('absensi.index') }}">Ambil absensi <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="cincin" style="--p: {{ $persen }}">
        <div><b>{{ $persen }}%</b><small>sudah diabsen</small></div>
    </div>
</section>

<h2 class="h5">Jadwal mengajar hari ini &middot; {{ \App\Models\Jadwal::namaHariIni() }}</h2>
@if ($jadwalHariIni->isEmpty())
    <div class="card card-body mb-4">Tidak ada jadwal hari ini. <a href="{{ route('jadwal.index') }}">Atur jadwal mengajar</a></div>
@else
    <div class="row g-3 mb-4">
        @foreach ($jadwalHariIni as $j)
        <div class="col-md-6 col-xl-4">
            <div class="card card-body stat d-flex flex-row justify-content-between align-items-center gap-3">
                <div>
                    <strong>{{ $j->mata_pelajaran }}</strong><br>
                    <span class="text-muted">Kelas {{ $j->kelas?->nama_kelas }}@if ($j->jam_mulai) &middot; {{ substr($j->jam_mulai, 0, 5) }}@if ($j->jam_selesai)&ndash;{{ substr($j->jam_selesai, 0, 5) }}@endif @endif</span>
                </div>
                <a class="btn btn-utama btn-sm" href="{{ route('absensi.show', $j->kelas_id) }}">Absen</a>
            </div>
        </div>
        @endforeach
    </div>
@endif

<h2 class="h5">Kehadiran hari ini</h2>
<div class="row g-3">
    <div class="col-xl-5">
        <div class="row g-3 h-100">
            @foreach (['hadir' => ['#1f9d6b', 'check-circle-fill'], 'sakit' => ['#f0a500', 'bandaid-fill'], 'izin' => ['#1aa6c9', 'envelope-paper-fill'], 'alpa' => ['#d94a5a', 'x-circle-fill']] as $status => [$warna, $ikon])
            <div class="col-6">
                <div class="card card-body stat h-100">
                    <div class="ikon" style="background: {{ $warna }}"><i class="bi bi-{{ $ikon }}"></i></div>
                    <div class="fs-2 fw-bold" data-angka="{{ $hariIni[$status] ?? 0 }}">0</div>
                    <div class="text-uppercase" style="letter-spacing: .1em; font-size: .8rem">{{ $status }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="col-xl-7">
        <div class="card card-body h-100">
            <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                <h3 class="h6 fw-bold m-0">Grafik per kelas &middot; semua pertemuan</h3>
                <div class="d-flex flex-wrap gap-3 small">
                    <span class="titik" style="--w: #1f9d6b">Hadir</span><span class="titik" style="--w: #f0a500">Sakit</span>
                    <span class="titik" style="--w: #1aa6c9">Izin</span><span class="titik" style="--w: #d94a5a">Alpa</span>
                    <span class="titik" style="--w: #c3d4d2">Belum diabsen</span>
                </div>
            </div>
            @forelse ($daftarKelas as $k)
                @php
                    $g = ($grafik[$k->id] ?? []) + ['hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0, 'pertemuan' => 0];
                    $kapasitas = max($k->siswa_count * $g['pertemuan'], 1);
                @endphp
                <div class="bar-baris">
                    <span class="bar-label">Kelas {{ $k->nama_kelas }}</span>
                    <div class="bar" role="img" aria-label="Kelas {{ $k->nama_kelas }}, {{ $g['pertemuan'] }} pertemuan: hadir {{ $g['hadir'] }}, sakit {{ $g['sakit'] }}, izin {{ $g['izin'] }}, alpa {{ $g['alpa'] }}">
                        @foreach (['hadir' => '#1f9d6b', 'sakit' => '#f0a500', 'izin' => '#1aa6c9', 'alpa' => '#d94a5a'] as $st => $warna)
                            @if ($g[$st])
                                <span style="width: {{ $g[$st] / $kapasitas * 100 }}%; background: {{ $warna }}" title="{{ ucfirst($st) }}: {{ $g[$st] }}">{{ $g[$st] }}</span>
                            @endif
                        @endforeach
                    </div>
                    <small class="bar-info">{{ $g['pertemuan'] }} pert.</small>
                </div>
            @empty
                <p class="mb-0">Belum ada kelas.</p>
            @endforelse
            <p class="text-muted small mb-0 mt-2">Angka di batang = total absen dari semua pertemuan yang sudah tersimpan. Batang penuh = jumlah siswa &times; jumlah pertemuan, bagian abu-abu = belum diabsen.</p>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('[data-angka]').forEach(el => {
        const target = +el.dataset.angka, mulai = performance.now(), tunda = el.closest('body').classList.contains('masuk') ? 2200 : 900;
        const jalan = t => {
            const p = Math.min(Math.max((t - mulai - tunda) / 900, 0), 1);
            el.textContent = Math.round(target * p);
            if (p < 1) requestAnimationFrame(jalan);
        };
        requestAnimationFrame(jalan);
    });
</script>
@endsection
