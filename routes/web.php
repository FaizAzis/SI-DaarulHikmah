<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\TahfidzController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\InsightController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AccountManagerController;

// 1. RUTE PUBLIK
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// 2. RUTE PENGALIH (REDIRECT) OTOMATIS SETELAH LOGIN
Route::get('/dashboard', function () {
    /** @var \App\Models\User $user */
    $user = Auth::user();

    if ($user->hasRole('admin') || $user->hasRole('staff')) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. KELOMPOK RUTE ADMIN & STAFF (MANAJEMEN PONDOK)

// KELOMPOK KHUSUS ADMIN (Hanya Admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Manajemen Akun (PENTING: Rute POST harus di atas Resource)
    Route::post('accounts/import', [AccountManagerController::class, 'import'])->name('accounts.import');
    Route::resource('accounts', AccountManagerController::class);

    // Smart Insight
    Route::get('/smart-insight', [InsightController::class, 'index'])->name('SmartInsight.index');
});

// KELOMPOK ADMIN & STAFF (Admin atau Staff/Ustadz bisa akses)
Route::middleware(['auth', 'role:admin|staff'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Manajemen Santri
    Route::post('/dataSantri/import', [SantriController::class, 'importCsv'])->name('dataSantri.import');
    Route::resource('dataSantri', SantriController::class)->names([
        'index' => 'dataSantri',
        'store' => 'dataSantri.store',
    ]);

    // Manajemen Tahfidz
    Route::get('/tahfidz', [TahfidzController::class, 'create'])->name('tahfidz');
    Route::post('/tahfidz', [TahfidzController::class, 'store'])->name('tahfidz.store');
    Route::get('/tahfidz/riwayat', [TahfidzController::class, 'index'])->name('tahfidz.riwayat');
    Route::delete('/riwayat/{id}', [TahfidzController::class, 'destroy'])->name('riwayat.destroy');
});


// 4. KELOMPOK RUTE GUEST / WALI SANTRI (MOBILE DASHBOARD)
Route::middleware(['auth', 'role:guest'])->prefix('user')->name('user.')->group(function () {

    // Dashboard Mobile
    Route::get('/dashboard', function () {
        return view('user.dashboard');
    })->name('dashboard');

    // Profil Mobile
    Route::get('/profile', function () {
        return view('user.profile');
    })->name('profile');

    // PERBAIKAN: Ubah 'tahfidz.index' menjadi 'tahfidz' (atau nama fungsi lain tanpa titik)
    Route::get('/tahfidz-santri', [UserController::class, 'tahfidz'])->name('tahfidz.index');
});

// 5. RUTE PROFIL DEFAULT (PENGATURAN AKUN)
Route::middleware('auth')->group(function () {
    Route::get('/profile-settings', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile-settings', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile-settings', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
