@extends('layouts.dashboard')

@section('title', 'Edit Kompetensi')
@section('page-heading', 'Edit Kompetensi')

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
    <a href="{{ route('settings.edit') }}" class="nav-link">
        <span class="nav-icon">⚙</span>
        <span class="nav-text">Profil & Pengaturan</span>
    </a>
@endsection

@section('content')
    <style>
        .form-panel {
            max-width: 760px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 27px;
            box-shadow: var(--shadow);
        }

        .form-description {
            color: var(--muted);
            font-size: 13px;
            margin: 7px 0 25px;
        }

        .form-group { margin-bottom: 20px; }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .form-control {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--bg);
            color: var(--text);
            font: inherit;
            font-size: 13px;
            outline: none;
        }

        .form-control:focus { border-color: var(--primary); }
        .form-control.is-invalid { border-color: #dc3545; }

        .error-text {
            display: block;
            color: #dc3545;
            font-size: 11px;
            margin-top: 6px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .submit-btn, .back-btn {
            padding: 12px 18px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            border: none;
        }

        .submit-btn { background: var(--primary); color: white; }
        .submit-btn:hover { background: var(--primary-dark); }
        .back-btn { background: var(--surface-hover); color: var(--text); }
    </style>

    <div class="form-panel">
        <h2 class="section-title" style="margin-bottom:0">Perbarui Kompetensi</h2>
        <p class="form-description">
            Ubah informasi kompetensi yang sudah kamu simpan.
        </p>

        <form
            action="{{ route('mahasiswa.competencies.update', $competency) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Kompetensi *</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $competency->name) }}"
                    required
                >
                @error('name') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="category">Kategori</label>
                <input
                    type="text"
                    id="category"
                    name="category"
                    class="form-control @error('category') is-invalid @enderror"
                    value="{{ old('category', $competency->category) }}"
                >
                @error('category') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="level">Tingkat Kemampuan *</label>
                <select
                    id="level"
                    name="level"
                    class="form-control @error('level') is-invalid @enderror"
                    required
                >
                    @foreach(['Dasar', 'Menengah', 'Mahir'] as $level)
                        <option
                            value="{{ $level }}"
                            @selected(old('level', $competency->level) === $level)
                        >
                            {{ $level }}
                        </option>
                    @endforeach
                </select>
                @error('level') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea
                    id="description"
                    name="description"
                    class="form-control @error('description') is-invalid @enderror"
                    rows="4"
                >{{ old('description', $competency->description) }}</textarea>
                @error('description') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="submit-btn">Simpan Perubahan</button>
                <a href="{{ route('mahasiswa.competencies.index') }}" class="back-btn">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection