@extends('layouts.auth')

@section('title', 'Login')

@section('content')

<div class="auth-heading">
    <h2>Selamat Datang Kembali!</h2>
    <p>Masuk ke akun SI-PKOM untuk melanjutkan perjalanan karier dan pengembangan kompetensimu.</p>
</div>

@if ($errors->any())
    <div class="alert">
        @foreach ($errors->all() as $error)
            <div>• {{ $error }}</div>
        @endforeach
    </div>
@endif

<form action="{{ route('login.process') }}" method="POST">
    @csrf

    <div class="form-group">
        <label for="email">Alamat Email</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="nama@email.com"
            autocomplete="email"
            required
        >
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Masukkan password"
            autocomplete="current-password"
            required
        >
    </div>

    <button type="submit" class="btn">
        Masuk ke SI-PKOM →
    </button>
</form>

<p class="footer-text">
    Belum memiliki akun?
    <a href="{{ route('register') }}">Daftar sekarang</a>
</p>

<a href="{{ route('home') }}" class="back-home">
    ← Kembali ke halaman utama
</a>

@endsection
