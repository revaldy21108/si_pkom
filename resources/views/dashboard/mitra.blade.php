@extends('layouts.auth')

@section('title', 'Dashboard Mitra')

@section('content')
    <h2>Dashboard Mitra</h2>
    <p class="subtitle">Selamat datang, {{ auth()->user()->name }}!</p>
    <p>Anda berhasil masuk sebagai Mitra Perusahaan / Instansi.</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn" type="submit">Logout</button>
    </form>
@endsection
