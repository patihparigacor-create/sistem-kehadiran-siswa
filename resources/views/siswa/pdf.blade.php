<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Siswa</title>
    <style>
        @page { margin: 32px 40px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #0b3b3c; }
        .kop { background: #075152; color: #fff; padding: 14px 18px; }
        .kop h1 { margin: 0; font-size: 17px; letter-spacing: 1px; }
        .kop p { margin: 3px 0 0; font-size: 10px; }
        .info { margin: 14px 0; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #075152; color: #fff; padding: 7px 6px; font-size: 10px; text-transform: uppercase; }
        table.data td { padding: 6px; border-bottom: 1px solid #c9dad9; }
        table.data tr:nth-child(even) td { background: #f1f7f6; }
        .c { text-align: center; }
        .kecil { color: #5b7c7b; font-size: 9px; margin-top: 18px; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>LAPORAN DATA SISWA</h1>
        <p>Sistem Informasi Kehadiran Siswa</p>
    </div>
    <div class="info">
        Guru: <strong>{{ $guru }}</strong><br>
        Keterangan: <strong>{{ $keterangan }}</strong><br>
        Jumlah siswa: <strong>{{ $siswa->count() }}</strong>
    </div>
    <table class="data">
        <thead><tr><th>No</th><th>NIS</th><th style="text-align:left">Nama</th><th>L/P</th><th>Kelas</th></tr></thead>
        <tbody>
        @forelse ($siswa as $s)
            <tr><td class="c">{{ $loop->iteration }}</td><td class="c">{{ $s->nis }}</td><td>{{ $s->nama }}</td><td class="c">{{ $s->jenis_kelamin }}</td><td class="c">{{ $s->kelas->nama_kelas ?? '-' }}</td></tr>
        @empty
            <tr><td colspan="5" class="c">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="kecil">Dicetak pada {{ $dicetak }} WIB</div>
</body>
</html>
