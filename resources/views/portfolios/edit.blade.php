@extends('layouts.dashboard')

@section('title', 'Edit Portofolio')
@section('page-heading', 'Edit Portofolio')

@section('sidebar')
    <p class="menu-title">Menu Utama</p>
    <a href="{{ route('dashboard.mahasiswa') }}" class="nav-link"><span class="nav-icon">⌂</span><span class="nav-text">Dashboard</span></a>
    <a href="{{ route('mahasiswa.competencies.index') }}" class="nav-link"><span class="nav-icon">✦</span><span class="nav-text">Kompetensi Saya</span></a>
    <a href="{{ route('mahasiswa.portfolios.index') }}" class="nav-link active"><span class="nav-icon">▣</span><span class="nav-text">Portofolio</span></a>
    <a href="{{ route('settings.edit') }}" class="nav-link"><span class="nav-icon">⚙</span><span class="nav-text">Profil & Pengaturan</span></a>
@endsection

@section('content')
<style>
    .form-panel { max-width:760px; background:var(--surface); border:1px solid var(--border); border-radius:13px; padding:27px; box-shadow:var(--shadow); }
    .form-description { color:var(--muted); font-size:13px; margin:7px 0 25px; }
    .form-group { margin-bottom:19px; }
    .form-group label { display:block; font-size:12px; font-weight:700; margin-bottom:9px; }
    .form-control { width:100%; padding:12px 13px; border:1px solid var(--border); border-radius:9px; background:var(--bg); color:var(--text); font:inherit; font-size:13px; }
    .form-control:focus { outline:1px solid var(--primary); }
    .error { display:block; color:#dc3545; font-size:11px; margin-top:6px; }
    .muted { display:block; color:var(--muted); font-size:11px; margin-top:7px; }
    .form-actions { display:flex; gap:10px; margin-top:24px; }
    .submit-btn,.back-btn { padding:12px 18px; border:0; border-radius:9px; font-size:12px; font-weight:700; cursor:pointer; text-decoration:none; }
    .submit-btn { background:var(--primary); color:white; }
    .back-btn { background:var(--surface-hover); color:var(--text); }
</style>

<div class="form-panel">
    <h2 class="section-title" style="margin-bottom:0">Edit Portofolio</h2>
    <p class="form-description">Perbarui informasi portofolio yang telah disimpan.</p>

    <form action="{{ route('mahasiswa.portfolios.update', $portfolio) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('portfolios._form', ['buttonText' => 'Simpan Perubahan'])
    </form>
</div>
@endsection