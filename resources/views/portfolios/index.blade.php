@extends('layouts.dashboard')

@section('title', 'Portofolio Saya')
@section('page-heading', 'Portofolio Saya')

@section('sidebar')
    <p class="menu-title">Menu Utama</p>
    <a href="{{ route('dashboard.mahasiswa') }}" class="nav-link">
        <span class="nav-icon">⌂</span>
        <span class="nav-text">Dashboard</span>
    </a>
    <a href="{{ route('mahasiswa.competencies.index') }}" class="nav-link">
        <span class="nav-icon">✦</span>
        <span class="nav-text">Kompetensi Saya</span>
    </a>
    <a href="portofolio" class="nav-link active">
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
<style>
    .portfolio-header { display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap; margin-bottom:22px; }
    .muted { color:var(--muted); font-size:13px; margin-top:6px; }
    .primary-btn { display:inline-block; background:var(--primary); color:white; padding:11px 16px; border-radius:9px; font-size:12px; font-weight:700; }
    .portfolio-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:17px; }
    .portfolio-card { background:var(--surface); border:1px solid var(--border); border-radius:13px; padding:21px; box-shadow:var(--shadow); }
    .portfolio-card h3 { font-size:16px; margin:12px 0 8px; }
    .portfolio-card p { font-size:13px; color:var(--muted); line-height:1.7; }
    .type-badge { display:inline-block; padding:6px 10px; border-radius:20px; color:var(--primary); background:var(--surface-hover); font-size:11px; font-weight:700; }
    .portfolio-actions { display:flex; flex-wrap:wrap; gap:8px; margin-top:17px; }
    .action-btn { padding:8px 12px; border:0; border-radius:8px; font-size:11px; font-weight:700; cursor:pointer; }
    .edit-btn { background:#fff1d9; color:#936000; }
    .delete-btn { background:#ffe8e8; color:#bd1e2d; }
    .file-link { color:var(--primary); font-size:12px; font-weight:700; }
    .alert-success { padding:13px 16px; border-radius:9px; background:#e8f8ee; color:#18743b; margin-bottom:18px; font-size:13px; }
    .empty-state { background:var(--surface); border:1px solid var(--border); border-radius:13px; padding:45px 20px; text-align:center; color:var(--muted); line-height:1.8; }
    @media(max-width:800px) { .portfolio-grid { grid-template-columns:1fr; } }
</style>

<div class="portfolio-header">
    <div>
        <h2 class="section-title" style="margin-bottom:0">Koleksi Portofolio</h2>
        <p class="muted">Tampilkan proyek, sertifikat, dan pengalaman terbaikmu.</p>
    </div>
    <a href="{{ route('mahasiswa.portfolios.create') }}" class="primary-btn">+ Tambah Portofolio</a>
</div>

@if(session('success'))
    <div class="alert-success">✓ {{ session('success') }}</div>
@endif

@if($portfolios->count())
    <div class="portfolio-grid">
        @foreach($portfolios as $portfolio)
            <article class="portfolio-card">
                <span class="type-badge">{{ ucfirst($portfolio->type) }}</span>
                <h3>{{ $portfolio->title }}</h3>
                <p>{{ $portfolio->description ?: 'Tidak ada deskripsi.' }}</p>

                @if($portfolio->issued_at)
                    <p style="margin-top:10px">Tanggal: {{ $portfolio->issued_at->format('d M Y') }}</p>
                @endif

                <div style="margin-top:13px">
                    @if($portfolio->file_path)
                        <a class="file-link" href="{{ asset('storage/'.$portfolio->file_path) }}" target="_blank" rel="noopener">
                            Lihat Berkas ↗
                        </a>
                    @endif

                    @if($portfolio->external_url)
                        <a class="file-link" href="{{ $portfolio->external_url }}" target="_blank" rel="noopener" style="margin-left:12px">
                            Buka Tautan ↗
                        </a>
                    @endif
                </div>

                <div class="portfolio-actions">
                    <a href="{{ route('mahasiswa.portfolios.edit', $portfolio) }}" class="action-btn edit-btn">Edit</a>

                    <form action="{{ route('mahasiswa.portfolios.destroy', $portfolio) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus portofolio ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="action-btn delete-btn" type="submit">Hapus</button>
                    </form>
                </div>
            </article>
        @endforeach
    </div>

    <div style="margin-top:20px">{{ $portfolios->links() }}</div>
@else
    <div class="empty-state">
        <h3 style="color:var(--text);margin-bottom:8px">Belum Ada Portofolio</h3>
        <p>Tambahkan proyek, sertifikat, atau pengalaman untuk memperkuat profil kariermu.</p>
        <a href="{{ route('mahasiswa.portfolios.create') }}" class="primary-btn" style="margin-top:18px">
            + Tambah Portofolio Pertama
        </a>
    </div>
@endif
@endsection