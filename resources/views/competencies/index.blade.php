@extends('layouts.dashboard')

@section('title', 'Kompetensi Saya')
@section('page-heading', 'Kompetensi Saya')

@section('sidebar')
    <p class="menu-title">Menu Utama</p>
    <a href="{{ route('dashboard.mahasiswa') }}" class="nav-link">
        <span class="nav-icon">⌂</span>
        <span class="nav-text">Dashboard</span>
    </a>
    <a href="{{ route('mahasiswa.competencies.index') }}" class="nav-link active">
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
    <style>
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .page-description {
            color: var(--muted);
            font-size: 13px;
            margin-top: 6px;
        }

        .primary-btn, .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 11px 16px;
            border: none;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s ease;
        }

        .primary-btn {
            background: var(--primary);
            color: white;
        }

        .primary-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .data-panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 22px;
            box-shadow: var(--shadow);
        }

        .alert-success {
            padding: 13px 16px;
            background: #e8f8ee;
            color: #18743b;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        html[data-theme="dark"] .alert-success {
            background: #173b29;
            color: #a6edbd;
        }

        .table-wrap {
            overflow-x: auto;
        }

        .competency-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        .competency-table th {
            text-align: left;
            color: var(--muted);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 14px 12px;
            border-bottom: 1px solid var(--border);
        }

        .competency-table td {
            padding: 16px 12px;
            border-bottom: 1px solid var(--border);
            font-size: 13px;
            color: var(--text);
        }

        .level-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            background: var(--surface-hover);
            color: var(--primary);
        }

        .action-group {
            display: flex;
            gap: 7px;
        }

        .edit-btn {
            background: #fff4df;
            color: #9a6500;
        }

        .delete-btn {
            background: #ffe8e8;
            color: #bd1e2d;
        }

        html[data-theme="dark"] .edit-btn {
            background: #49391e;
            color: #ffd58a;
        }

        html[data-theme="dark"] .delete-btn {
            background: #49252b;
            color: #ff9ba5;
        }

        .action-btn:hover {
            transform: translateY(-2px);
        }

        .empty-state {
            text-align: center;
            padding: 45px 15px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            font-size: 12px;
        }

        .pagination a, .pagination span {
            color: var(--primary);
            padding: 6px 10px;
        }
    </style>

    <div class="page-header">
        <div>
            <h2 class="section-title" style="margin-bottom:0">Daftar Kompetensi</h2>
            <p class="page-description">
                Kelola keahlian dan kemampuan yang kamu miliki.
            </p>
        </div>

        <a href="{{ route('mahasiswa.competencies.create') }}" class="primary-btn">
            + Tambah Kompetensi
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    <div class="data-panel">
        <div class="table-wrap">
            @if($competencies->count())
                <table class="competency-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Kompetensi</th>
                            <th>Kategori</th>
                            <th>Tingkat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($competencies as $index => $competency)
                            <tr>
                                <td>{{ $competencies->firstItem() + $index }}</td>
                                <td>
                                    <strong>{{ $competency->name }}</strong>
                                    @if($competency->description)
                                        <p style="color:var(--muted);font-size:11px;margin-top:5px">
                                            {{ \Illuminate\Support\Str::limit($competency->description, 65) }}
                                        </p>
                                    @endif
                                </td>
                                <td>{{ $competency->category ?: 'Belum dikategorikan' }}</td>
                                <td>
                                    <span class="level-badge">{{ $competency->level }}</span>
                                </td>
                                <td>
                                    <div class="action-group">
                                        <a
                                            href="{{ route('mahasiswa.competencies.edit', $competency) }}"
                                            class="action-btn edit-btn"
                                        >Edit</a>

                                        <form
                                            action="{{ route('mahasiswa.competencies.destroy', $competency) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus kompetensi ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn delete-btn">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="pagination">
                    {{ $competencies->links() }}
                </div>
            @else
                <div class="empty-state">
                    <h3 style="color:var(--text);margin-bottom:8px">
                        Belum Ada Kompetensi
                    </h3>
                    <p>
                        Kamu belum menambahkan kompetensi apa pun.<br>
                        Mulai tambahkan keahlian yang kamu miliki.
                    </p>
                    <a
                        href="{{ route('mahasiswa.competencies.create') }}"
                        class="primary-btn"
                        style="margin-top:18px"
                    >
                        + Tambah Kompetensi Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection