<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use app\Http\Controllers\CabangController;      

Route::get('/login', function () {
    return view('login');
});

route :: post('/login', [LoginController::class, 'process'])->name('login.process');

// Route Login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('auth.login');
Route::post('/login/process', [LoginController::class, 'login'])->name('login');



// Route Register
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Route Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// ========== ROUTE YANG MEMERLUKAN LOGIN (WAJIB AUTH) ==========
Route::middleware('auth')->group(function () {
    
    // 1. DASHBOARD (sudah ada)
    
    // ========== 2. ROUTE UNTUK MASTER DATA ==========
    
    // Data Cabang (hanya untuk superadmin)
    Route::resource('cabang', \App\Http\Controllers\CabangController::class);
    
    // Data Ranting (hanya untuk superadmin & cabang)
    Route::resource('ranting', \App\Http\Controllers\RantingController::class);
    
    // Data AUM (Amal Usaha Muhammadiyah)
    Route::resource('aum', \App\Http\Controllers\AumController::class);
    
    // Data Anggota
    Route::resource('anggota', \App\Http\Controllers\AnggotaController::class);
    
    // Data Masjid
    Route::resource('masjid', \App\Http\Controllers\MasjidController::class);
    
    // ========== 3. ROUTE UNTUK OPERASIONAL ==========
    
    // Data Kegiatan
    Route::resource('kegiatan', \App\Http\Controllers\KegiatanController::class);
    
    // Data Keuangan & Aset
    Route::resource('keuangan', \App\Http\Controllers\KeuanganController::class);
    
    // ========== 4. ROUTE UNTUK LAPORAN (FITUR CETAK PDF) ==========
    
    // Halaman pilihan laporan
    Route::get('/laporan', [\App\Http\Controllers\LaporanController::class, 'index'])->name('laporan.index');
    
    // Cetak laporan dalam format PDF
    Route::get('/laporan/cetak/{jenis}', [\App\Http\Controllers\LaporanController::class, 'cetak'])->name('laporan.cetak');
    
    // Export ke Excel
    Route::get('/laporan/excel/{jenis}', [\App\Http\Controllers\LaporanController::class, 'exportExcel'])->name('laporan.excel');
    
    // ========== 5. ROUTE UNTUK FILTER DATA (AJAX) ==========
    
    // Filter data anggota berdasarkan cabang/ranting
    Route::get('/filter/anggota', [\App\Http\Controllers\AnggotaController::class, 'filter'])->name('filter.anggota');
    
    // Filter data kegiatan berdasarkan bulan/tahun
    Route::get('/filter/kegiatan', [\App\Http\Controllers\KegiatanController::class, 'filter'])->name('filter.kegiatan');
    
    // ========== 6. ROUTE UNTUK MANAJEMEN USER & ROLE ==========
    
    // Manajemen user (hanya untuk superadmin)
    Route::resource('users', \App\Http\Controllers\UserController::class);
    
    // ========== 7. ROUTE UNTUK PROFILE USER ==========
    
    // Halaman profile
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    
    // Update profile
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    
    // Hapus akun
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // ========== 8. ROUTE UNTUK API/CHART DATA (untuk dashboard) ==========
    
    // API endpoint untuk mengambil data chart (bisa dipanggil via AJAX)
    Route::get('/api/chart/anggota', [\App\Http\Controllers\DashboardController::class, 'getAnggotaChartData']);
    Route::get('/api/chart/keuangan', [\App\Http\Controllers\DashboardController::class, 'getKeuanganChartData']);
    
});