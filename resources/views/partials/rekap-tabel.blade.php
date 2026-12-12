<table class="table rekap">
    <thead>
        <tr><th rowspan="2">No</th><th rowspan="2">NIS</th><th rowspan="2" class="nama">Nama siswa</th><th colspan="20">Pertemuan ke-</th><th colspan="4">Jumlah</th></tr>
        <tr>
            @foreach ($tanggal as $i => $t)
                <th>{{ ($blok - 1) * 20 + $i + 1 }}<small>{{ $t ? \Carbon\Carbon::parse($t)->format('d/m') : '-' }}</small></th>
            @endforeach
            <th>H</th><th>S</th><th>I</th><th>A</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($siswa as $s)
        @php $hitung = collect($peta[$s->id] ?? [])->countBy(); @endphp
        <tr>
            <td>{{ $loop->iteration }}</td><td>{{ $s->nis }}</td><td class="nama">{{ $s->nama }}</td>
            @foreach ($tanggal as $t)
                @php $huruf = $t ? (['hadir' => 'H', 'sakit' => 'S', 'izin' => 'I', 'alpa' => 'A'][$peta[$s->id][$t] ?? ''] ?? '') : ''; @endphp
                <td class="l-{{ $huruf }}">{{ $huruf }}</td>
            @endforeach
            <td class="jml">{{ $hitung['hadir'] ?? 0 }}</td><td class="jml">{{ $hitung['sakit'] ?? 0 }}</td><td class="jml">{{ $hitung['izin'] ?? 0 }}</td><td class="jml">{{ $hitung['alpa'] ?? 0 }}</td>
        </tr>
    @empty
        <tr><td colspan="27">Belum ada siswa.</td></tr>
    @endforelse
    </tbody>
</table>
