@extends('layouts.auth')

@section('title', 'Dashboard Admin')

@section('content')
    <h2>Dashboard Admin</h2>
    <p class="subtitle">Selamat datang, {{ auth()->user()->name }}!</p>
    <p>Anda berhasil masuk sebagai Administrator SI-PKOM.</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn" type="submit">Logout</button>
    </form>
@endsection
