<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DudiController;
use App\Http\Controllers\MouController;
use App\Http\Controllers\KurikulumController;
use App\Http\Controllers\PembelajaranController;
use App\Http\Controllers\PklController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisKerjaSamaController;
use App\Http\Controllers\KategoriKerjasamaController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\BeasiswaController;
use App\Http\Controllers\AgendaKegiatanController;
use App\Http\Controllers\SerapanLulusanController;
use App\Http\Controllers\PerusahaanDashboardController;
use App\Http\Controllers\DudiDashboardController;
use App\Http\Controllers\PesertaPklController;
use App\Http\Controllers\AkunLoginMitraController;
use App\Http\Controllers\SiswaController;


// Emergency migrate — akses via browser, ganti "RAHASIA" dengan token sendiri
Route::get('/migrate/{token}', function ($token) {
    if ($token !== 'RAHASIA') {
        abort(403, 'Token tidak valid.');
    }
    try {
        Artisan::call('migrate', ['--force' => true]);
        $out = Artisan::output();
        Artisan::call('config:clear');
        Artisan::call('cache:clear');
        return '<pre>' . $out . "\n\n✅ Migrate, config:clear, cache:clear berhasil.</pre>";
    } catch (\Exception $e) {
        return '<pre>❌ Error: ' . $e->getMessage() . '</pre>';
    }
});

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [LoginController::class, 'login']);

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('dudi/{dudi}/link-user', [DudiController::class, 'linkUser'])->name('dudi.linkUser');
    Route::delete('dudi/{dudi}/unlink-user/{user}', [DudiController::class, 'unlinkUser'])->name('dudi.unlinkUser');
    Route::get('dudi/{id}/export-pdf', [DudiController::class, 'exportPdf'])->name('dudi.exportPdf');
    Route::post('dudi/{dudi}/reset-password/{user}', [DudiController::class, 'resetPasswordPerusahaan'])->name('dudi.resetPassword');
    Route::post('dudi/{dudi}/reset-kode', [DudiController::class, 'resetKodeDudi'])->name('dudi.resetKode');
    Route::resource('dudi', DudiController::class);
    Route::get('mou/cetak-pdf', [MouController::class, 'cetakPdf'])->name('mou.cetakPdf');
    Route::resource('mou', MouController::class);
    Route::resource('jenis-kerja-sama', JenisKerjaSamaController::class);
    Route::resource('kategori-kerjasama', KategoriKerjasamaController::class);
    Route::resource('siswa', SiswaController::class)->names('admin.siswa');
    Route::get('akun-login-mitra', [AkunLoginMitraController::class, 'index'])->name('akun-login-mitra.index');
    Route::resource('kurikulum', KurikulumController::class);
    Route::resource('pembelajaran', PembelajaranController::class);
    Route::get('pkl/{pkl}/surat-pengantar', [PklController::class, 'suratPengantar'])->name('pkl.surat-pengantar');
    Route::resource('pkl', PklController::class);

    Route::resource('beasiswa', BeasiswaController::class);
    Route::resource('agenda-kegiatan', AgendaKegiatanController::class);
    Route::resource('serapan-lulusan', SerapanLulusanController::class);

    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/cetak/{jenis}', [LaporanController::class, 'cetak'])->name('laporan.cetak');
    Route::get('laporan/unduh-pdf/{jenis}', [LaporanController::class, 'unduhPdf'])->name('laporan.unduhPdf');

    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
});

Route::middleware(['auth', 'role:perusahaan'])->prefix('perusahaan')->name('perusahaan.')->group(function () {

    Route::get('/dashboard', [PerusahaanDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/dudi', [DudiDashboardController::class, 'index'])->name('dashboard.dudi');
    Route::get('/dashboard/dudi/{dudi}', [DudiDashboardController::class, 'show'])->name('dashboard.dudi.show');
    Route::get('/profil', [PerusahaanDashboardController::class, 'profil'])->name('profil');
    Route::post('/profil/update', [PerusahaanDashboardController::class, 'updateProfil'])->name('profil.update');
    Route::post('/profil/logo', [PerusahaanDashboardController::class, 'uploadLogo'])->name('profil.logo');
    Route::get('/mou', [PerusahaanDashboardController::class, 'mou'])->name('mou');
    Route::post('/mou/upload', [PerusahaanDashboardController::class, 'uploadMou'])->name('mou.upload');
    Route::get('/pkl', [PerusahaanDashboardController::class, 'pkl'])->name('pkl');
    Route::get('/pkl/{siswa}/kehadiran', [PesertaPklController::class, 'getKehadiran'])->name('pkl.kehadiran');
    Route::post('/pkl/{siswa}/nilai', [PesertaPklController::class, 'storeNilai'])->name('pkl.nilai.store');
    Route::post('/profil/ubah-password', [PerusahaanDashboardController::class, 'updatePassword'])->name('profil.password');
    Route::post('/profil/ubah-email', [PerusahaanDashboardController::class, 'updateEmail'])->name('profil.email');
});

// Route Darurat untuk membuat tabel database otomatis lewat browser
Route::get('/jalankan-migrasi-pkl', function () {
    try {
        // 1. Bersihkan cache konfigurasi lama agar .env terbaru terbaca
        Artisan::call('config:clear');
        Artisan::call('cache:clear');
        
        // 2. Jalankan migrasi database paksa
        Artisan::call('migrate', ['--force' => true]);
        
        return "Salam sukses cok! Semua tabel database proyek PKL berhasil dibuat otomatis di hostingan.";
    } catch (\Exception $e) {
        return "Waduh gagal cok! Error: " . $e->getMessage();
    }
});
