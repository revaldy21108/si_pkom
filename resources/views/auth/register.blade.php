@extends('layouts.auth')

@section('title', 'Registrasi')

@section('content')

<div class="auth-heading">
    <h2>Bergabung Bersama Kami!</h2>
    <p>Buat akun SI-PKOM dan mulai membuka peluang baru untuk masa depan profesionalmu.</p>
</div>

@if ($errors->any())
    <div class="alert">
        @foreach ($errors->all() as $error)
            <div>• {{ $error }}</div>
        @endforeach
    </div>
@endif

<form action="{{ route('register.process') }}" method="POST">
    @csrf

    <div class="form-group">
        <label for="name">Nama Lengkap / Penanggung Jawab</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            placeholder="Masukkan nama lengkap"
            autocomplete="name"
            required
        >
    </div>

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
        <label for="role">Jenis Akun</label>
        <select id="role" name="role" required>
            <option value="">Pilih jenis akun</option>

            <option value="mahasiswa" {{ old('role') == 'mahasiswa' ? 'selected' : '' }}>
                Mahasiswa / Alumni
            </option>

            <option value="mitra" {{ old('role') == 'mitra' ? 'selected' : '' }}>
                Mitra Perusahaan / Instansi
            </option>
        </select>
    </div>

    <div class="form-group" id="company-field" style="display:none;">
        <label for="company_name">Nama Perusahaan / Instansi</label>
        <input
            type="text"
            id="company_name"
            name="company_name"
            value="{{ old('company_name') }}"
            placeholder="Masukkan nama perusahaan"
        >
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Minimal 8 karakter"
            autocomplete="new-password"
            required
        >
    </div>

    <div class="form-group">
        <label for="password_confirmation">Konfirmasi Password</label>
        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            placeholder="Ulangi password"
            autocomplete="new-password"
            required
        >
    </div>

    <button type="submit" class="btn">
        Buat Akun Sekarang →
    </button>
</form>

<p class="footer-text">
    Sudah memiliki akun?
    <a href="{{ route('login') }}">Login di sini</a>
</p>

<a href="{{ route('home') }}" class="back-home">
    ← Kembali ke halaman utama
</a>

<script>
    const roleSelect = document.getElementById('role');
    const companyField = document.getElementById('company-field');
    const companyInput = document.getElementById('company_name');

    function updateCompanyField() {
        const isPartner = roleSelect.value === 'mitra';

        companyField.style.display = isPartner ? 'block' : 'none';
        companyInput.required = isPartner;

        if (!isPartner) {
            companyInput.value = '';
        }
    }

    roleSelect.addEventListener('change', updateCompanyField);
    updateCompanyField();
</script>

@endsection
