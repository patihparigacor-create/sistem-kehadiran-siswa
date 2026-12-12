<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Kehadiran 20 Pertemuan</title>
    <style>
        @page { margin: 26px 30px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #0b3b3c; }
        .kop { background: #075152; color: #fff; padding: 10px 14px; }
        .kop h1 { margin: 0; font-size: 15px; letter-spacing: 1px; }
        .kop p { margin: 2px 0 0; font-size: 9px; }
        .info { margin: 8px 0; border-collapse: collapse; }
        .info td { padding: 1px 12px 1px 0; font-size: 10px; }
        table.rekap { width: 100%; border-collapse: collapse; text-align: center; }
        .rekap th { background: #075152; color: #fff; padding: 4px 2px; font-size: 8px; border: 1px solid #fff; }
        .rekap th small { display: block; font-weight: normal; font-size: 6px; }
        .rekap td { padding: 4px 2px; border: 1px solid #c9dad9; font-size: 8.5px; }
        .rekap .nama { text-align: left; padding-left: 5px; white-space: nowrap; }
        .rekap .jml { background: #e4efed; font-weight: bold; }
        .l-H, .l-S, .l-I, .l-A { font-weight: bold; }
        .l-H { color: #1f7a55; } .l-S { color: #b87800; } .l-I { color: #1387a9; } .l-A { color: #c0392b; }
        .ket { margin-top: 8px; font-size: 9px; }
        .ket b { padding-right: 2px; }
        .ttd { width: 100%; margin-top: 14px; }
        .ttd td { width: 50%; text-align: center; font-size: 9px; }
        .kecil { color: #5b7c7b; font-size: 8px; margin-top: 8px; }
    </style>
</head>
<body>
@foreach ($bagian as $b)
    @php $kelas = $b['kelas']; $siswa = $b['siswa']; $tanggal = $b['tanggal']; $peta = $b['peta']; $blok = $b['blok']; @endphp
    @if (! $loop->first) <div style="page-break-before: always"></div> @endif

    <div class="kop">
        <h1>REKAPITULASI KEHADIRAN SISWA</h1>
        <p>Sistem Informasi Kehadiran Siswa</p>
    </div>
    <table class="info">
        <tr>
            <td>Kelas: <strong>{{ $kelas->nama_kelas }}</strong></td>
            <td>Mata pelajaran: <strong>{{ $mapel }}</strong></td>
            <td>Guru: <strong>{{ $guru }}</strong></td>
            <td>Pertemuan: <strong>{{ ($blok - 1) * 20 + 1 }}&ndash;{{ $blok * 20 }}</strong></td>
            <td>Jumlah siswa: <strong>{{ $siswa->count() }}</strong></td>
        </tr>
    </table>

    @include('partials.rekap-tabel')

    <div class="ket">
        <strong>Keterangan:</strong>
        <b class="l-H">H</b> = Hadir (masuk) &nbsp;&nbsp;
        <b class="l-S">S</b> = Sakit &nbsp;&nbsp;
        <b class="l-I">I</b> = Izin &nbsp;&nbsp;
        <b class="l-A">A</b> = Alpa &nbsp;&nbsp;
        Kolom kosong = belum ada absen. Angka di bawah nomor pertemuan adalah tanggal (hari/bulan).
    </div>
    <table class="ttd"><tr><td></td><td>Guru,<br><br><br><strong>{{ $guru }}</strong></td></tr></table>
    <div class="kecil">Dicetak pada {{ $dicetak }} WIB</div>
@endforeach
</body>
</html>
