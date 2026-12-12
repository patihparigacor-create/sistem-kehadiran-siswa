@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
<h1 class="h4 mb-4">Profil Saya</h1>
@if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

<form method="POST" action="{{ route('profil.update') }}" style="max-width: 560px">
    @csrf @method('PUT')

    <div class="card card-body mb-4">
        <h2 class="h5 mb-3">Data guru</h2>
        <label class="form-label" for="name">Nama lengkap</label>
        <input class="form-control mb-3" id="name" name="name" value="{{ old('name', $user->name) }}" required>
        <label class="form-label" for="email">Email</label>
        <input class="form-control mb-3" type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
        <label class="form-label" for="mapel">Mata pelajaran</label>
        <select class="form-select" id="mapel" name="mata_pelajaran">
            <option value="">-- Pilih mata pelajaran --</option>
            @foreach (\App\Models\Jadwal::MAPEL as $m)
                <option value="{{ $m }}" @selected(old('mata_pelajaran', $user->mata_pelajaran) === $m)>{{ $m }}</option>
            @endforeach
        </select>
    </div>

    <div class="card card-body mb-4">
        <h2 class="h5 mb-1">Ganti password</h2>
        <p class="text-muted small">Kosongkan jika tidak ingin mengganti password.</p>
        <label class="form-label" for="password_lama">Password lama</label>
        <input class="form-control mb-3" type="password" id="password_lama" name="password_lama" autocomplete="current-password">
        <label class="form-label" for="password">Password baru (minimal 8 karakter)</label>
        <input class="form-control mb-3" type="password" id="password" name="password" autocomplete="new-password">
        <label class="form-label" for="password_confirmation">Ulangi password baru</label>
        <input class="form-control" type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
    </div>

    <button class="btn btn-utama">Simpan perubahan</button>
</form>
@endsection
