@extends('layouts.app')
@section('title', 'Absen '.$kelas->nama_kelas)

@section('content')
<a class="btn-kembali" href="{{ route('absensi.index') }}" title="Kembali" aria-label="Kembali ke daftar kelas"><i class="bi bi-arrow-left"></i></a>
<h1 class="h4 mt-2">Absen kelas {{ $kelas->nama_kelas }}</h1>

@if (session('sukses')) <div class="alert alert-success">{{ session('sukses') }}</div> @endif
@if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

<form method="GET" class="mb-3" style="max-width: 220px">
    <label class="form-label" for="tanggal">Tanggal</label>
    <input class="form-control" type="date" id="tanggal" name="tanggal" value="{{ $tanggal }}" max="{{ today()->toDateString() }}" onchange="this.form.submit()">
</form>

<form method="POST" action="{{ route('absensi.store', $kelas->id) }}">
    @csrf
    <input type="hidden" name="tanggal" value="{{ $tanggal }}">
    <input type="hidden" name="ubah" id="ubah" value="0">
    @php $terkunci = $absen->isNotEmpty(); @endphp
    @if ($terkunci)
        <div class="alert" id="banner"><i class="bi bi-lock-fill"></i> Absen tanggal ini sudah tersimpan. Klik <strong>Update</strong> untuk mengubahnya.</div>
    @endif
    <fieldset id="isi" @disabled($terkunci)>
    <div class="table-responsive">
        <table class="table bg-white align-middle">
            <thead><tr><th>No</th><th>NIS</th><th>Nama</th><th>Kehadiran</th></tr></thead>
            <tbody>
            @forelse ($siswa as $s)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $s->nis }}</td>
                    <td>{{ $s->nama }}</td>
                    <td class="text-nowrap">
                        @foreach (['hadir', 'sakit', 'izin', 'alpa'] as $st)
                            <label class="me-3">
                                <input type="radio" name="status[{{ $s->id }}]" value="{{ $st }}" @checked(($absen[$s->id]->status ?? 'hadir') === $st)>
                                {{ ucfirst($st) }}
                            </label>
                        @endforeach
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada siswa di kelas ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    </fieldset>
    @if ($siswa->isNotEmpty())
        <button class="btn btn-utama mb-4" id="simpan" @if ($terkunci) hidden @endif>{{ $terkunci ? 'Simpan perubahan' : 'Simpan absen' }}</button>
        @if ($terkunci)
            <button type="button" class="btn btn-outline-secondary mb-4" id="update"><i class="bi bi-pencil-square"></i> Update</button>
        @endif
    @endif
</form>
<script>
    document.getElementById('update')?.addEventListener('click', e => {
        document.getElementById('isi').disabled = false;
        document.getElementById('ubah').value = 1;
        document.getElementById('simpan').hidden = false;
        e.currentTarget.hidden = true;
        document.getElementById('banner').innerHTML = '<i class="bi bi-unlock-fill"></i> Mode update aktif. Ubah absen lalu klik <strong>Simpan perubahan</strong>.';
    });
</script>
@endsection
