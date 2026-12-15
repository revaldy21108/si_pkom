<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AccountSettingsController;
use App\Http\Controllers\CompetencyController;
use App\Http\Controllers\PortfolioController;

// Halaman utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Autentikasi untuk pengunjung
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});

// Pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;

        return match ($role) {
            'admin' => redirect()->route('dashboard.admin'),
            'mahasiswa' => redirect()->route('dashboard.mahasiswa'),
            'mitra' => redirect()->route('dashboard.mitra'),
            default => abort(403),
        };
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Dashboard Admin
    Route::get('/admin/dashboard', function () {
        return view('dashboard.admin');
    })->middleware('role:admin')->name('dashboard.admin');

    // Dashboard Mahasiswa
    Route::get('/mahasiswa/dashboard', function () {
        return view('dashboard.mahasiswa');
    })->middleware('role:mahasiswa')->name('dashboard.mahasiswa');

    // CRUD Kompetensi Mahasiswa
    Route::middleware('role:mahasiswa')->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::resource('kompetensi', CompetencyController::class)
            ->except(['show'])
            ->parameters(['kompetensi' => 'competency'])
            ->names('competencies');
    });

    // CRUD Portofolio Mahasiswa
    Route::middleware('role:mahasiswa')
        ->prefix('mahasiswa')
        ->name('mahasiswa.')
        ->group(function () {
            Route::resource('portofolio', PortfolioController::class)
                ->except(['show'])
                ->parameters(['portofolio' => 'portfolio'])
                ->names('portfolios');
        });

    // Dashboard Mitra
    Route::get('/mitra/dashboard', function () {
        return view('dashboard.mitra');
    })->middleware('role:mitra')->name('dashboard.mitra');

    // Profil dan Pengaturan Akun
    Route::get('/pengaturan', [AccountSettingsController::class, 'edit'])
        ->name('settings.edit');

    Route::put('/pengaturan/profil', [AccountSettingsController::class, 'updateProfile'])
        ->name('settings.profile.update');

    Route::put('/pengaturan/akun', [AccountSettingsController::class, 'updateAccount'])
        ->name('settings.account.update');

    Route::put('/pengaturan/password', [AccountSettingsController::class, 'updatePassword'])
        ->name('settings.password.update');

    // Update Foto
    Route::post('/pengaturan/foto-profil', [AccountSettingsController::class, 'updatePhoto'])
        ->name('settings.photo.update');

    Route::delete('/pengaturan/foto-profil', [AccountSettingsController::class, 'deletePhoto'])
        ->name('settings.photo.delete');
});
