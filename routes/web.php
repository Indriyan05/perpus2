<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\LaporanController;

/*
|--------------------------------------------------------------------------
| Landing Page
|--------------------------------------------------------------------------
*/

Route::get('/', action: function () {
    return view('landing');
});

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Dashboard (Protected Routes)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Admin Dashboard
    Route::get('/admin/dashboard', function () {
        return view('dashboard.admin', ['user' => auth()->user()]);
    })->name('dashboard.admin');

    // Petugas Dashboard
    Route::get('/petugas/dashboard', [PetugasController::class, 'dashboard'])->name('dashboard.petugas');

    // User Dashboard
    Route::get('/user/dashboard', function () {
        $userId = auth()->id();
        $totalPeminjaman = \App\Models\Peminjaman::where('user_id', $userId)->count();
        $totalPengembalian = \App\Models\Pengembalian::where('user_id', $userId)->count();
        // Buku dipinjam = peminjaman disetujui dikurangi yang sudah dikembalikan
        $bukuDipinjam = \App\Models\Peminjaman::where('user_id', $userId)
            ->where('status', 'disetujui')
            ->count() - \App\Models\Pengembalian::where('user_id', $userId)->count();
        $bukuDipinjam = max(0, $bukuDipinjam);
        return view('dashboard.user', [
            'user' => auth()->user(),
            'totalPeminjaman' => $totalPeminjaman,
            'totalPengembalian' => $totalPengembalian,
            'bukuDipinjam' => $bukuDipinjam,
        ]);
    })->name('dashboard.user');
    
   // Download laporan PDF
   Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');
    /*
    |--------------------------------------------------------------------------
    | Master Data (CRUD)
    |--------------------------------------------------------------------------
    */
    
    // Route khusus untuk user melihat peminjaman mereka (harus sebelum resource)
    Route::get('peminjaman-saya', [PeminjamanController::class, 'userIndex'])->name('peminjaman.user');
    
    // Route tambahan untuk peminjaman (harus sebelum resource)
    Route::get('peminjaman/bukti/{id}', [PeminjamanController::class, 'bukti'])->name('peminjaman.bukti');
    
    Route::resource('kategori', KategoriController::class);
    Route::resource('buku', BukuController::class);
    Route::resource('peminjaman', PeminjamanController::class);
    Route::resource('pengembalian', PengembalianController::class);
    Route::resource('ulasan', UlasanController::class);
    Route::resource('user', UserController::class);
    Route::resource('petugas', PetugasController::class);
    Route::resource('laporan', LaporanController::class);
    
    // Route tambahan untuk pengembalian
    Route::get('pengembalian/bukti/{id}', [PengembalianController::class, 'bukti'])->name('pengembalian.bukti');
});Route::put('peminjaman/setuju/{id}', [PeminjamanController::class, 'setuju'])->name('peminjaman.setuju');
Route::put('peminjaman/tolak/{id}', [PeminjamanController::class, 'tolak'])->name('peminjaman.tolak');