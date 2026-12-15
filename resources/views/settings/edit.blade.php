@extends('layouts.dashboard')

@section('title', 'Pengaturan Akun')
@section('page-heading', 'Profil & Pengaturan Akun')

@section('sidebar')
    <p class="menu-title">Menu Utama</p>

    @if($user->role === 'mahasiswa')
        <a href="{{ route('dashboard.mahasiswa') }}" class="nav-link">
            <span class="nav-icon">⌂</span>
            <span class="nav-text">Dashboard</span>
        </a>
    @elseif($user->role === 'mitra')
        <a href="{{ route('dashboard.mitra') }}" class="nav-link">
            <span class="nav-icon">⌂</span>
            <span class="nav-text">Dashboard</span>
        </a>
    @else
        <a href="{{ route('dashboard.admin') }}" class="nav-link">
            <span class="nav-icon">⌂</span>
            <span class="nav-text">Dashboard</span>
        </a>
    @endif

    <p class="menu-title">Akun</p>
    <a href="{{ route('settings.edit') }}" class="nav-link active">
        <span class="nav-icon">⚙</span>
        <span class="nav-text">Profil & Pengaturan</span>
    </a>
@endsection

@push('styles')
<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css"
>
@endpush

@section('content')
<style>
    .settings-heading {
        margin-bottom: 22px;
    }

    .settings-heading h1 {
        font-size: 23px;
        margin-bottom: 7px;
    }

    .settings-heading p {
        color: var(--muted);
        font-size: 13px;
    }

    .settings-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 13px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: var(--shadow);
    }

    .settings-card h3 {
        font-size: 16px;
        margin-bottom: 7px;
    }

    .settings-description {
        font-size: 12px;
        color: var(--muted);
        margin-bottom: 22px;
    }

    .settings-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
    }

    .settings-field {
        margin-bottom: 17px;
    }

    .settings-field.full {
        grid-column: 1 / -1;
    }

    .settings-field label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .settings-field input,
    .settings-field textarea {
        width: 100%;
        padding: 12px 13px;
        background: var(--bg);
        color: var(--text);
        border: 1px solid var(--border);
        border-radius: 9px;
        font: inherit;
        font-size: 13px;
        outline: none;
    }

    .settings-field input:focus,
    .settings-field textarea:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(189,30,45,.08);
    }

    .settings-field textarea {
        min-height: 95px;
        resize: vertical;
    }

    .settings-field small {
        display: block;
        color: var(--muted);
        margin-top: 6px;
        font-size: 11px;
    }

    .settings-button {
        border: none;
        border-radius: 9px;
        padding: 12px 19px;
        background: var(--primary);
        color: white;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .settings-button:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
    }

    .settings-alert {
        padding: 13px 15px;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .settings-success {
        background: #dcfce7;
        color: #166534;
    }

    .settings-error {
        background: #fee2e2;
        color: #991b1b;
    }

    .settings-identity {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .settings-avatar {
        width: 75px;
        height: 75px;
        border-radius: 50%;
        overflow: hidden;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        background: var(--surface-hover);
        color: var(--primary);
        font-size: 26px;
        font-weight: 800;
    }

    .settings-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .settings-identity p {
        font-size: 12px;
        color: var(--muted);
        margin-top: 5px;
    }

    /* POP-UP CROP FOTO */
    .crop-modal[hidden] {
        display: none !important;
    }

    .crop-modal {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(10, 12, 20, .72);
        backdrop-filter: blur(6px);
    }

    .crop-dialog {
        width: 100%;
        max-width: 560px;
        background: var(--surface);
        color: var(--text);
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 23px;
        box-shadow: 0 25px 80px rgba(0,0,0,.3);
        animation: cropPopup .25s ease;
    }

    @keyframes cropPopup {
        from {
            opacity: 0;
            transform: translateY(15px) scale(.97);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .crop-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 18px;
    }

    .crop-header h3 {
        font-size: 18px;
        margin-bottom: 5px;
    }

    .crop-header p,
    .crop-preview-info {
        color: var(--muted);
        font-size: 12px;
    }

    .crop-close {
        border: none;
        background: var(--surface-hover);
        color: var(--text);
        border-radius: 9px;
        width: 34px;
        height: 34px;
        font-size: 23px;
        cursor: pointer;
    }

    .crop-container {
        width: 100%;
        height: 340px;
        background: #171923;
        overflow: hidden;
        border-radius: 12px;
    }

    .crop-container img {
        display: block;
        max-width: 100%;
    }

    .crop-container .cropper-container {
        width: 100% !important;
    }

    .crop-tools {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 9px;
        margin-top: 17px;
    }

    .crop-tool,
    .crop-cancel {
        border: 1px solid var(--border);
        border-radius: 9px;
        padding: 10px 15px;
        background: var(--surface-hover);
        color: var(--text);
        cursor: pointer;
        transition: .2s;
    }

    .crop-tool:hover,
    .crop-cancel:hover {
        border-color: var(--primary);
        color: var(--primary);
    }

    .crop-preview-info {
        text-align: center;
        margin-top: 13px;
    }

    .crop-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 22px;
    }

    @media(max-width: 500px) {
        .crop-dialog {
            padding: 16px;
        }

        .crop-container {
            height: 270px;
        }

        .crop-actions {
            flex-direction: column-reverse;
        }

        .crop-actions button {
            width: 100%;
        }
    }

    @media(max-width: 650px) {
        .settings-grid {
            grid-template-columns: 1fr;
        }

        .settings-field.full {
            grid-column: auto;
        }

        .settings-card {
            padding: 18px;
        }
    }
</style>

<div class="settings-heading">
    <h1>Profil & Pengaturan</h1>
    <p>Kelola informasi pribadi dan keamanan akun SI-PKOM kamu.</p>
</div>

@if(session('success'))
    <div class="settings-alert settings-success">
        ✓ {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="settings-alert settings-error">
        <strong>Periksa kembali data yang dimasukkan:</strong>
        <ul style="margin:8px 0 0 20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="settings-card">
    <div class="settings-identity">
        <<div class="settings-avatar">
            @if($user->avatar_path)
                <img
                    src="{{ asset('storage/' . $user->avatar_path) }}"
                    alt="Foto profil {{ $user->name }}"
                >
            @else
                {{ strtoupper(substr($user->name, 0, 1)) }}
            @endif
        </div>
        <div>
            <h3>{{ $user->name }}</h3>
            <p>{{ ucfirst($user->role) }} · {{ $user->email }}</p>
        </div>
    </div>

    <div style="margin-bottom:25px;">
        <form
            action="{{ route('settings.photo.update') }}"
            method="POST"
            enctype="multipart/form-data"
            id="photoUploadForm"
        >
            @csrf

            <div class="settings-field">
                <label for="avatar">Unggah Foto Profil</label>

                <input
                    type="file"
                    id="avatar"
                    name="avatar"
                    accept="image/jpeg,image/png,image/webp"
                    required
                >

                <small>
                    Pilih foto dari komputer. Foto akan dipotong menjadi persegi 1:1.
                    Maksimal 2 MB.
                </small>
            </div>

            <button type="submit" class="settings-button" id="uploadPhotoButton" disabled>
                Unggah Foto Profil
            </button>
        </form>

        <div id="cropModal" class="crop-modal" hidden>
            <div class="crop-dialog">

                <div class="crop-header">
                    <div>
                        <h3>Atur Foto Profil</h3>
                        <p>Geser dan sesuaikan posisi foto agar terlihat sempurna.</p>
                    </div>

                    <button type="button" id="closeCropModal" class="crop-close">
                        &times;
                    </button>
                </div>

                <div class="crop-container">
                    <img id="cropImage" src="" alt="Foto yang akan dipotong">
                </div>

                <div class="crop-tools">
                    <button type="button" id="zoomOut" class="crop-tool">
                        −
                    </button>

                    <button type="button" id="zoomIn" class="crop-tool">
                        +
                    </button>

                    <button type="button" id="rotateLeft" class="crop-tool">
                        ↶ Putar
                    </button>

                    <button type="button" id="resetCrop" class="crop-tool">
                        Reset
                    </button>
                </div>

                <div class="crop-preview-info">
                    Rasio 1:1 · Geser foto untuk mengatur posisi
                </div>

                <div class="crop-actions">
                    <button type="button" id="cancelCrop" class="crop-cancel">
                        Batal
                    </button>

                    <button type="button" id="confirmCrop" class="settings-button">
                        Gunakan Foto Ini
                    </button>
                </div>

            </div>
        </div>

        @if($user->avatar_path)
            <form
                action="{{ route('settings.photo.delete') }}"
                method="POST"
                style="margin-top:12px;"
                onsubmit="return confirm('Yakin ingin menghapus foto profil?')"
            >
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="settings-button"
                    style="background:#777;"
                >
                    Hapus Foto Profil
                </button>
            </form>
        @endif
    </div>

    <h3>Informasi Akun</h3>
    <p class="settings-description">
        Ubah nama dan alamat email yang digunakan untuk login.
    </p>

    <form action="{{ route('settings.account.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="settings-grid">
            <div class="settings-field">
                <label for="name">Nama Lengkap / Penanggung Jawab</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required
                >
            </div>

            <div class="settings-field">
                <label for="email">Alamat Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    required
                >
            </div>
        </div>

        <button type="submit" class="settings-button">
            Simpan Informasi Akun
        </button>
    </form>
</div>

@if($user->role === 'mahasiswa')
    @php($profile = $user->studentProfile)

    <div class="settings-card">
        <h3>Profil Mahasiswa</h3>
        <p class="settings-description">
            Lengkapi identitas akademik dan informasi pribadi kamu.
        </p>

        <form action="{{ route('settings.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="settings-grid">
                <div class="settings-field">
                    <label for="nim">NIM (Nomor Induk Mahasiswa) *</label>
                    <input
                        type="text"
                        id="nim"
                        name="nim"
                        value="{{ old('nim', $profile?->nim) }}"
                        placeholder="Masukkan NIM"
                        required
                    >
                </div>

                <div class="settings-field">
                    <label for="study_program">Program Studi</label>
                    <input
                        type="text"
                        id="study_program"
                        name="study_program"
                        value="{{ old('study_program', $profile?->study_program) }}"
                        placeholder="Contoh: Pendidikan Ilmu Komputer"
                    >
                </div>

                <div class="settings-field">
                    <label for="faculty">Fakultas</label>
                    <input
                        type="text"
                        id="faculty"
                        name="faculty"
                        value="{{ old('faculty', $profile?->faculty) }}"
                        placeholder="Masukkan fakultas"
                    >
                </div>

                <div class="settings-field">
                    <label for="phone">Nomor Telepon</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $profile?->phone) }}"
                        placeholder="08xxxxxxxxxx"
                    >
                </div>

                <div class="settings-field">
                    <label for="graduation_year">Tahun Lulus</label>
                    <input
                        type="number"
                        id="graduation_year"
                        name="graduation_year"
                        min="2000"
                        max="2100"
                        value="{{ old('graduation_year', $profile?->graduation_year) }}"
                        placeholder="Contoh: 2027"
                    >
                </div>

                <div class="settings-field full">
                    <label for="address">Alamat</label>
                    <textarea id="address" name="address">{{ old('address', $profile?->address) }}</textarea>
                </div>

                <div class="settings-field full">
                    <label for="bio">Tentang Saya</label>
                    <textarea id="bio" name="bio" placeholder="Ceritakan minat, kemampuan, atau tujuan karier kamu...">{{ old('bio', $profile?->bio) }}</textarea>
                </div>
            </div>

            <button type="submit" class="settings-button">
                Simpan Profil Mahasiswa
            </button>
        </form>
    </div>

@elseif($user->role === 'mitra')
    @php($profile = $user->partnerProfile)

    <div class="settings-card">
        <h3>Profil Perusahaan / Instansi</h3>
        <p class="settings-description">
            Kelola informasi perusahaan atau instansi yang kamu wakili.
        </p>

        <form action="{{ route('settings.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="settings-grid">
                <div class="settings-field">
                    <label for="company_name">Nama Perusahaan *</label>
                    <input
                        type="text"
                        id="company_name"
                        name="company_name"
                        value="{{ old('company_name', $profile?->company_name) }}"
                        required
                    >
                </div>

                <div class="settings-field">
                    <label for="contact_person">Nama Penanggung Jawab</label>
                    <input
                        type="text"
                        id="contact_person"
                        name="contact_person"
                        value="{{ old('contact_person', $profile?->contact_person) }}"
                    >
                </div>

                <div class="settings-field">
                    <label for="industry">Bidang Industri</label>
                    <input
                        type="text"
                        id="industry"
                        name="industry"
                        value="{{ old('industry', $profile?->industry) }}"
                    >
                </div>

                <div class="settings-field">
                    <label for="website">Website Perusahaan</label>
                    <input
                        type="url"
                        id="website"
                        name="website"
                        value="{{ old('website', $profile?->website) }}"
                        placeholder="https://contoh.com"
                    >
                </div>

                <div class="settings-field">
                    <label for="phone">Nomor Telepon</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $profile?->phone) }}"
                    >
                </div>

                <div class="settings-field full">
                    <label for="address">Alamat Perusahaan</label>
                    <textarea id="address" name="address">{{ old('address', $profile?->address) }}</textarea>
                </div>

                <div class="settings-field full">
                    <label for="description">Deskripsi Perusahaan</label>
                    <textarea id="description" name="description">{{ old('description', $profile?->description) }}</textarea>
                </div>
            </div>

            <button type="submit" class="settings-button">
                Simpan Profil Perusahaan
            </button>
        </form>
    </div>
@else
    <div class="settings-card">
        <h3>Profil Administrator</h3>
        <p class="settings-description">
            Akun administrator menggunakan informasi akun di atas.
            Pengelolaan data administratif akan tersedia di dashboard Admin.
        </p>
    </div>
@endif

<div class="settings-card">
    <h3>Keamanan Akun</h3>
    <p class="settings-description">
        Ganti password secara berkala untuk menjaga keamanan akun.
    </p>

    <form action="{{ route('settings.password.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="settings-grid">
            <div class="settings-field full">
                <label for="current_password">Password Saat Ini</label>
                <input
                    type="password"
                    id="current_password"
                    name="current_password"
                    required
                    autocomplete="current-password"
                >
            </div>

            <div class="settings-field">
                <label for="password">Password Baru</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    minlength="8"
                    autocomplete="new-password"
                >
            </div>

            <div class="settings-field">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    minlength="8"
                    autocomplete="new-password"
                >
            </div>
        </div>

        <button type="submit" class="settings-button">
            Perbarui Password
        </button>
    </form>
</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('avatar');
    const form = document.getElementById('photoUploadForm');
    const uploadButton = document.getElementById('uploadPhotoButton');

    const modal = document.getElementById('cropModal');
    const image = document.getElementById('cropImage');

    const closeButton = document.getElementById('closeCropModal');
    const cancelButton = document.getElementById('cancelCrop');
    const confirmButton = document.getElementById('confirmCrop');

    let cropper = null;
    let croppedFileReady = false;
    let originalObjectUrl = null;

    function closeModal() {
        modal.hidden = true;

        if (cropper) {
            cropper.destroy();
            cropper = null;
        }

        if (originalObjectUrl) {
            URL.revokeObjectURL(originalObjectUrl);
            originalObjectUrl = null;
        }

        image.removeAttribute('src');
    }

    function cancelSelection() {
        closeModal();
        input.value = '';
        croppedFileReady = false;
        uploadButton.disabled = true;
    }

    input.addEventListener('change', function (event) {
        const file = event.target.files[0];

        if (!file) return;

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Gunakan foto JPG, PNG, atau WEBP.');
            cancelSelection();
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            cancelSelection();
            return;
        }

        croppedFileReady = false;
        uploadButton.disabled = true;

        originalObjectUrl = URL.createObjectURL(file);
        image.src = originalObjectUrl;
        modal.hidden = false;

        image.onload = function () {
            if (cropper) {
                cropper.destroy();
            }

            cropper = new Cropper(image, {
                aspectRatio: 1,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 0.9,
                responsive: true,
                restore: false,
                guides: true,
                center: true,
                highlight: true,
                background: false,
                movable: true,
                zoomable: true,
                zoomOnWheel: true,
                rotatable: true,
                scalable: false,
                minCropBoxWidth: 100,
                minCropBoxHeight: 100
            });
        };
    });

    document.getElementById('zoomIn').addEventListener('click', function () {
        if (cropper) cropper.zoom(0.1);
    });

    document.getElementById('zoomOut').addEventListener('click', function () {
        if (cropper) cropper.zoom(-0.1);
    });

    document.getElementById('rotateLeft').addEventListener('click', function () {
        if (cropper) cropper.rotate(-90);
    });

    document.getElementById('resetCrop').addEventListener('click', function () {
        if (cropper) cropper.reset();
    });

    closeButton.addEventListener('click', cancelSelection);
    cancelButton.addEventListener('click', cancelSelection);

    confirmButton.addEventListener('click', function () {
        if (!cropper) return;

        confirmButton.disabled = true;
        confirmButton.textContent = 'Memproses...';

        const canvas = cropper.getCroppedCanvas({
            width: 600,
            height: 600,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high'
        });

        canvas.toBlob(function (blob) {
            if (!blob) {
                alert('Gagal memproses foto. Silakan coba kembali.');
                confirmButton.disabled = false;
                confirmButton.textContent = 'Gunakan Foto Ini';
                return;
            }

            const croppedFile = new File(
                [blob],
                'profile-photo.jpg',
                { type: 'image/jpeg' }
            );

            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(croppedFile);

            input.files = dataTransfer.files;

            croppedFileReady = true;
            uploadButton.disabled = false;

            closeModal();

            confirmButton.disabled = false;
            confirmButton.textContent = 'Gunakan Foto Ini';
        }, 'image/jpeg', 0.88);
    });

    form.addEventListener('submit', function (event) {
        if (!croppedFileReady) {
            event.preventDefault();
            alert('Silakan pilih dan crop foto terlebih dahulu.');
        }
    });

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            cancelSelection();
        }
    });
});
</script>
@endpush

@endsection
