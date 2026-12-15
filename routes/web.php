<?php

use App\Http\Controllers\Admin\AdopsiController as AdminAdopsiController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HewanController;
use App\Http\Controllers\AdopsiUserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ===== POV PENGUNJUNG WEBSITE (USER) ===== //
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');
Route::get('/katalog-hewan', [HomeController::class, 'katalogHewan'])->name('user.katalog-hewan');
Route::get('/hewan/{hewan}', [HomeController::class, 'detailHewan'])->name('user.hewan.detail');

// ===== PENGARAH SETELAH LOGIN / REGISTER ===== //
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.beranda');
})->middleware('auth')->name('dashboard');

// ===== FITUR WAJIB LOGIN (PROFIL & FORMULIR ADOPSI) ===== //
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Langsung ke formulir pengajuan adopsi
    Route::get('/adopsi/{hewan}', [AdopsiUserController::class, 'create'])->name('user.adopsi.create');
    Route::post('/adopsi/{hewan}', [AdopsiUserController::class, 'store'])->name('user.adopsi.store');
    Route::get('/riwayat-adopsi', [AdopsiUserController::class, 'riwayat'])->name('user.adopsi.riwayat');
});

// ===== POV ADMIN (wajib login DAN role admin) ===== //
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Data Hewan (Search + Upload Foto + Pagination)
    Route::resource('hewan', HewanController::class);

    // Daftar Pengajuan Adopsi
    Route::get('/adopsi', [AdminAdopsiController::class, 'index'])->name('adopsi.index');
    Route::get('/adopsi/{adopsi}/edit', [AdminAdopsiController::class, 'edit'])->name('adopsi.edit');
    Route::put('/adopsi/{adopsi}', [AdminAdopsiController::class, 'update'])->name('adopsi.update');
});

require __DIR__.'/auth.php';
