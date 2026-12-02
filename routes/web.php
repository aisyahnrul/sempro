<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\DosenController;
use App\Http\Controllers\Admin\BimbinganController;
use App\Http\Controllers\Admin\MonitoringController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Mahasiswa\ProposalController;
use App\Http\Controllers\Mahasiswa\PengajuanGantiBimbinganController;
use App\Http\Controllers\Dosen\BimbinganController as DosenBimbinganController;
use App\Http\Controllers\Dosen\ReviewController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\Kaprodi\PergantianController as KaprodiPergantianController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\DokumenProposalController;

Route::get('/', function () {
    if (auth()->check()) {
        $user=auth()->user();
        if ($user->aktifKaprodi()) return redirect()->route('kaprodi.dashboard');
        if ($user->hasRole('admin')) return redirect()->route('admin.dashboard');
        if ($user->hasRole('dosen')) return redirect()->route('dosen.dashboard');
        if ($user->hasRole('mahasiswa')) return redirect()->route('mahasiswa.dashboard');
    }
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/ubah-password', [PasswordController::class, 'edit'])
        ->name('password.edit');

    Route::put('/ubah-password', [PasswordController::class, 'update'])
        ->name('password.update');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
// Route::view('/dashboard', 'dashboard')->middleware('auth')->name('dashboard');
// Dashboard Admin
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::view('/admin/dashboard', 'admin.dashboard')
        ->name('admin.dashboard');
    Route::resource('/admin/mahasiswa', MahasiswaController::class)->names('admin.mahasiswa')->middleware('can:users.manage');
    Route::put('/admin/mahasiswa/{id_mhs}/reset-password', [MahasiswaController::class, 'resetPassword'])
    ->name('admin.mahasiswa.reset-password')->middleware('can:users.manage');
    Route::resource('/admin/dosen', DosenController::class)->names('admin.dosen')->middleware('can:users.manage');
    Route::put('/admin/dosen/{id_dosen}/reset-password', [DosenController::class, 'resetPassword'])
    ->name('admin.dosen.reset-password')->middleware('can:users.manage');
    Route::get('/admin/bimbingan', [BimbinganController::class, 'index'])->name('admin.bimbingan.index');
    Route::get('/admin/bimbingan/{id_mhs}/detail', [BimbinganController::class, 'detail'])->name('admin.bimbingan.detail');
    Route::get('/admin/bimbingan/dosen/{id_dosen}', [BimbinganController::class, 'dosenDetail'])->name('admin.bimbingan.dosen_detail');
    // Pergantian langsung dan approval oleh Admin dihentikan pada V2.
    // Keputusan permohonan sekarang hanya melalui route Kaprodi.
    Route::post('/admin/bimbingan', [BimbinganController::class, 'store'])->name('admin.bimbingan.store')->middleware('can:bimbingan.record');
    Route::get('/admin/monitoring', [MonitoringController::class, 'index'])
    ->name('admin.monitoring.index');
    Route::get('/admin/jadwal', [JadwalController::class, 'index'])->name('admin.jadwal.index');
    Route::get('/admin/jadwal/{id}/create', [JadwalController::class, 'create'])->name('admin.jadwal.create');
    Route::post('/admin/jadwal/{id}', [JadwalController::class, 'store'])->name('admin.jadwal.store');
    Route::get('/admin/bimbingan/pengajuan_ganti',[BimbinganController::class, 'pengajuanGanti'])->name('admin.bimbingan.pengajuan_ganti')->middleware('can:pergantian.monitor');
});


// Dashboard Mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::view('/mahasiswa/dashboard', 'mahasiswa.dashboard')
        ->name('mahasiswa.dashboard');

    Route::get('/mahasiswa/proposal', [ProposalController::class, 'index'])
        ->name('mahasiswa.proposal.index');

    Route::get('/mahasiswa/proposal/create', [ProposalController::class, 'create'])
        ->name('mahasiswa.proposal.create');

    Route::post('/mahasiswa/proposal', [ProposalController::class, 'store'])
        ->name('mahasiswa.proposal.store');
    Route::get('/mahasiswa/proposal/revisi', [ProposalController::class, 'revisi'])
    ->name('mahasiswa.proposal.revisi');

    Route::post('/mahasiswa/proposal/revisi', [ProposalController::class, 'uploadRevisi'])
        ->name('mahasiswa.proposal.uploadRevisi');
    Route::get('/mahasiswa/jadwal', [ProposalController::class, 'jadwal'])
    ->name('mahasiswa.jadwal.index');
    Route::get('/mahasiswa/ganti-dosen',[PengajuanGantiBimbinganController::class, 'create'])->name('mahasiswa.bimbingan-ganti.create');    
    Route::post('/mahasiswa/ganti-dosen',[PengajuanGantiBimbinganController::class, 'store'])->name('mahasiswa.bimbingan-ganti.store');

});


// Dashboard Dosen
Route::middleware(['auth', 'role:dosen'])->group(function () {

    Route::get('/dosen/dashboard', [DosenBimbinganController::class, 'dashboard'])
        ->name('dosen.dashboard');
    Route::get('/dosen/bimbingan', [DosenBimbinganController::class, 'index'])->name('dosen.bimbingan.index');
    Route::get('/dosen/review/{id}', [ReviewController::class, 'show'])
    ->name('dosen.review.show');
    Route::get('/dosen/review/file/{id_ver}', [ReviewController::class, 'file'])
        ->name('dosen.review.file');    
    Route::post('/dosen/review/{id}', [ReviewController::class, 'store'])
    ->name('dosen.review.store');
});

// Keputusan akademik Kaprodi: permission dan jabatan aktif diperiksa kembali di controller.
Route::middleware(['auth', 'role:kaprodi','can:pergantian.decide'])->prefix('kaprodi')->name('kaprodi.')->group(function () {
    Route::get('/dashboard',[KaprodiPergantianController::class,'dashboard'])->name('dashboard');
    Route::get('/pergantian',[KaprodiPergantianController::class,'index'])->name('pergantian.index');
    Route::get('/pergantian/{id_pengajuan}',[KaprodiPergantianController::class,'show'])->name('pergantian.show');
    Route::put('/pergantian/{id_pengajuan}/setujui',[KaprodiPergantianController::class,'setujui'])->name('pergantian.setujui');
    Route::put('/pergantian/{id_pengajuan}/tolak',[KaprodiPergantianController::class,'tolak'])->name('pergantian.tolak');
});
Route::middleware('auth')->group(function () {
    Route::get('/notifikasi',[NotifikasiController::class,'index'])->name('notifikasi.index');
    Route::post('/notifikasi/{id}/baca',[NotifikasiController::class,'baca'])->name('notifikasi.baca');
});

Route::middleware('auth')->group(function () {
    Route::get('/dokumen/{id_ver}/preview',[DokumenProposalController::class,'preview'])->name('dokumen.preview');
    Route::get('/dokumen/{id_ver}/download',[DokumenProposalController::class,'download'])->name('dokumen.download');
});