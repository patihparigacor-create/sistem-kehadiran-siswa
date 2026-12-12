@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="card mx-auto mt-5" style="max-width: 400px">
    <div class="card-body p-4">
        <h1 class="h4 mb-4">Masuk ke Kehadiran Siswa</h1>
        @error('login') <div class="alert alert-danger">{{ $message }}</div> @enderror
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label class="form-label" for="login">Email atau nama</label>
            <input class="form-control mb-3" type="text" id="login" name="login" value="{{ old('login') }}" required autofocus>
            <label class="form-label" for="password">Password</label>
            <input class="form-control mb-3" type="password" id="password" name="password" required>
            <label class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember"> Ingat saya</label>
            <button class="btn btn-utama w-100">Masuk</button>
        </form>
        <p class="text-center mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
    </div>
</div>
@endsection
