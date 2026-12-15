@extends('layouts.dashboard')

@section('title', 'Dashboard Mahasiswa')
@section('page-heading', 'Dashboard Mahasiswa')

@section('sidebar')
    <p class="menu-title">Menu Utama</p>
    <a href="{{ route('dashboard.mahasiswa') }}" class="nav-link active">
        <span class="nav-icon">⌂</span>
        <span class="nav-text">Dashboard</span>
    </a>
    <a href="{{ route('mahasiswa.competencies.index') }}" class="nav-link">
        <span class="nav-icon">✦</span>
        <span class="nav-text">Kompetensi Saya</span>
    </a>
    <a href="portofolio" class="nav-link">
        <span class="nav-icon">▣</span>
        <span class="nav-text">Portofolio</span>
    </a>

    <p class="menu-title">Pengembangan Karier</p>
    <a href="#lowongan" class="nav-link">
        <span class="nav-icon">⌕</span>
        <span class="nav-text">Cari Lowongan</span>
    </a>
    <a href="#lamaran" class="nav-link">
        <span class="nav-icon">▤</span>
        <span class="nav-text">Lamaran Saya</span>
    </a>
    <a href="#kegiatan" class="nav-link">
        <span class="nav-icon">▦</span>
        <span class="nav-text">Kegiatan Karier</span>
    </a>

    <p class="menu-title">Preferensi</p>
    <a href="{{ route('settings.edit') }}" class="nav-link">
        <span class="nav-icon">⚙</span>
        <span class="nav-text">Profil & Pengaturan</span>
    </a>
@endsection

@section('content')
    @php
        $profile = auth()->user()->studentProfile;

        $competencyCount = $profile?->competencies()->count() ?? 0;
        $portfolioCount = $profile?->portfolios()->count() ?? 0;
        $applicationCount = $profile?->applications()->count() ?? 0;

        $activeJobCount = \App\Models\Job::where('status', 'aktif')->count();

        $recentJobs = \App\Models\Job::where('status', 'aktif')
            ->latest()
            ->take(5)
            ->get();

        $upcomingEvents = \App\Models\CareerEvent::where('status', 'aktif')
            ->whereNotNull('start_at')
            ->where('start_at', '>=', now())
            ->orderBy('start_at')
            ->take(5)
            ->get();
    @endphp

    <div class="welcome" id="ringkasan">
        <h1>Selamat Datang, {{ auth()->user()->name }}!</h1>
        <p>
            Kembangkan kompetensi, bangun portofolio, dan temukan
            peluang karier terbaik melalui SI-PKOM.
        </p>
    </div>

    <h2 class="section-title">Ringkasan Aktivitas</h2>

    <div class="stats">
        <div class="stat-card" id="kompetensi">
            <small>Total Kompetensi</small>
            <h2 class="count-up" data-count="{{ $competencyCount }}">0</h2>
            <p>Kompetensi yang kamu miliki</p>
        </div>

        <div class="stat-card" id="portofolio">
            <small>Total Portofolio</small>
            <h2 class="count-up" data-count="{{ $portfolioCount }}">0</h2>
            <p>Proyek dan sertifikat</p>
        </div>

        <div class="stat-card" id="lamaran">
            <small>Total Lamaran</small>
            <h2 class="count-up" data-count="{{ $applicationCount }}">0</h2>
            <p>Lamaran yang telah dikirim</p>
        </div>

        <div class="stat-card" id="lowongan">
            <small>Lowongan Aktif</small>
            <h2 class="count-up" data-count="{{ $activeJobCount }}">0</h2>
            <p>Peluang kerja dan magang</p>
        </div>
    </div>

    <div class="panel-grid">
        <div class="panel">
            <h3>Lowongan Terbaru</h3>

            @forelse ($recentJobs as $job)
                <div class="item">
                    <strong>{{ $job->title }}</strong>
                    <p>{{ $job->location ?? 'Lokasi tidak dicantumkan' }}</p>
                </div>
            @empty
                <div class="empty">
                    Belum ada lowongan yang dipublikasikan.<br>
                    Lowongan terbaru akan muncul di sini.
                </div>
            @endforelse
        </div>

        <div class="panel" id="kegiatan">
            <h3>Kegiatan Karier Mendatang</h3>

            @forelse ($upcomingEvents as $event)
                <div class="item">
                    <strong>{{ $event->title }}</strong>
                    <p>
                        {{ $event->start_at->format('d M Y, H:i') }}
                    </p>
                </div>
            @empty
                <div class="empty">
                    Belum ada kegiatan karier mendatang.
                </div>
            @endforelse
        </div>
    </div>
@endsection
