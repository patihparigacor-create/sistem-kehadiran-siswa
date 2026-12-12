@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
<div class="card mx-auto mt-5" style="max-width: 400px">
    <div class="card-body p-4">
        <h1 class="h4 mb-4">Daftar akun guru</h1>
        @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <label class="form-label" for="name">Nama lengkap</label>
            <input class="form-control mb-3" id="name" name="name" value="{{ old('name') }}" required autofocus>
            <label class="form-label" for="email">Email</label>
            <input class="form-control mb-3" type="email" id="email" name="email" value="{{ old('email') }}" required>
            <label class="form-label" for="mapel">Mata pelajaran</label>
            <select class="form-select mb-3" id="mapel" name="mata_pelajaran">
                <option value="">-- Pilih mata pelajaran --</option>
                @foreach (\App\Models\Jadwal::MAPEL as $m)
                    <option value="{{ $m }}" @selected(old('mata_pelajaran') === $m)>{{ $m }}</option>
                @endforeach
            </select>
            <label class="form-label" for="password">Password (minimal 8 karakter)</label>
            <input class="form-control mb-3" type="password" id="password" name="password" required>
            <label class="form-label" for="password_confirmation">Ulangi password</label>
            <input class="form-control mb-3" type="password" id="password_confirmation" name="password_confirmation" required>
            <button class="btn btn-utama w-100">Daftar</button>
        </form>
        <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div>
</div>
@endsection
