<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\DosenController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\DokumenProposalController;
use App\Http\Controllers\PergantianBimbinganController;
use App\Http\Controllers\BimbinganController;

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

    Route::get('/ubah-password', [
        PasswordController::class, 'edit'
    ])->name('password.edit');

    Route::put('/ubah-password', [
        PasswordController::class, 'update'
    ])->name('password.update');

    Route::put('/akun/email', [
        PasswordController::class, 'updateEmail'
    ])->middleware('throttle:3,1')
      ->name('email.update');

    Route::get('/email/verify/{id}/{hash}', [
        PasswordController::class, 'verifyEmail'
    ])->middleware(['signed', 'throttle:6,1'])
      ->name('verification.verify');

    Route::post('/email/verification-notification', [
        PasswordController::class, 'resendVerification'
    ])->middleware('throttle:3,1')
      ->name('verification.send');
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
    Route::get('/admin/bimbingan', [BimbinganController::class, 'index'])
        ->name('admin.bimbingan.index')
        ->middleware('can:bimbingan.view.all');
    Route::post('/admin/bimbingan', [BimbinganController::class, 'store'])
    ->name('admin.bimbingan.store')
    ->middleware('can:bimbingan.record');
    
    Route::get('/admin/bimbingan/{id_mhs}/detail', [BimbinganController::class, 'detail'])
        ->name('admin.bimbingan.detail')
        ->middleware('can:bimbingan.view.all');
    Route::get('/admin/bimbingan/{id_mhs}/pergantian', [
        PergantianBimbinganController::class,
        'createByAdmin'
    ])
        ->name('admin.bimbingan.pergantian.create')
        ->middleware('can:pergantian.request');

    Route::post('/admin/bimbingan/{id_mhs}/pergantian', [
        PergantianBimbinganController::class,
        'storeByAdmin'
    ])
        ->name('admin.bimbingan.pergantian.store')
        ->middleware('can:pergantian.request');

    Route::get('/admin/bimbingan/dosen/{id_dosen}', [BimbinganController::class, 'dosenDetail'])
        ->name('admin.bimbingan.dosen_detail')
        ->middleware('can:bimbingan.view.all');
    // Pergantian langsung dan approval oleh Admin dihentikan pada V2.
    // Keputusan permohonan sekarang hanya melalui route Kaprodi.
    Route::get('/admin/monitoring', [ProposalController::class, 'monitoring'])
    ->name('admin.monitoring.index')
    ->middleware('can:monitoring.view');
    Route::get('/admin/jadwal', [JadwalController::class, 'index'])
        ->name('admin.jadwal.index')
        ->middleware('can:jadwal.manage');

    Route::get('/admin/jadwal/{id}/create', [JadwalController::class, 'create'])
        ->name('admin.jadwal.create')
        ->middleware('can:jadwal.manage');

    Route::post('/admin/jadwal/{id}', [JadwalController::class, 'store'])
        ->name('admin.jadwal.store')
        ->middleware('can:jadwal.manage');
    Route::get('/admin/bimbingan/pengajuan_ganti',[PergantianBimbinganController::class, 'pengajuanGanti'])->name('admin.bimbingan.pengajuan_ganti')->middleware('can:pergantian.monitor');
});


// Dashboard Mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::view('/mahasiswa/dashboard', 'mahasiswa.dashboard')
        ->name('mahasiswa.dashboard');

Route::get('/mahasiswa/proposal', [ProposalController::class, 'index'])
    ->name('mahasiswa.proposal.index')
    ->middleware('can:proposal.submit');

Route::get('/mahasiswa/proposal/create', [ProposalController::class, 'create'])
    ->name('mahasiswa.proposal.create')
    ->middleware('can:proposal.submit');

Route::post('/mahasiswa/proposal', [ProposalController::class, 'store'])
    ->name('mahasiswa.proposal.store')
    ->middleware('can:proposal.submit');

Route::get('/mahasiswa/proposal/revisi', [ProposalController::class, 'revisi'])
    ->name('mahasiswa.proposal.revisi')
    ->middleware('can:proposal.submit');

Route::post('/mahasiswa/proposal/revisi', [ProposalController::class, 'uploadRevisi'])
    ->name('mahasiswa.proposal.uploadRevisi')
    ->middleware('can:proposal.submit');
Route::get('/mahasiswa/jadwal', [JadwalController::class, 'mahasiswaIndex'])
    ->name('mahasiswa.jadwal.index')
    ->middleware('can:jadwal.view.own');

Route::get(
    '/mahasiswa/ganti-dosen',
    [PergantianBimbinganController::class, 'create']
)
->middleware('can:pergantian.request')
->name('mahasiswa.bimbingan-ganti.create');

Route::post(
    '/mahasiswa/ganti-dosen',
    [PergantianBimbinganController::class, 'store']
)
->middleware('can:pergantian.request')
->name('mahasiswa.bimbingan-ganti.store');
});


// Dashboard Dosen
Route::middleware(['auth', 'role:dosen'])->group(function () {

    Route::get('/dosen/dashboard', [BimbinganController::class, 'dosenDashboard'])
        ->name('dosen.dashboard')
        ->middleware('can:bimbingan.view.own');

    Route::get('/dosen/bimbingan', [BimbinganController::class, 'dosenIndex'])
        ->name('dosen.bimbingan.index')
        ->middleware('can:bimbingan.view.own');
    Route::get('/dosen/review/{id}', [ProposalController::class, 'reviewShow'])
        ->name('dosen.review.show')
        ->middleware('can:proposal.review');

    Route::get('/dosen/review/file/{id_ver}', [ProposalController::class, 'reviewFile'])
        ->name('dosen.review.file')
        ->middleware('can:proposal.review');

    Route::post('/dosen/review/{id}', [ProposalController::class, 'reviewStore'])
        ->name('dosen.review.store');
});

// Keputusan akademik Kaprodi: role, permission, dan kesesuaian prodi diperiksa di controller dan middleware.
Route::middleware(['auth', 'role:kaprodi','can:pergantian.decide'])->prefix('kaprodi')->name('kaprodi.')->group(function () {
    Route::get('/dashboard',[PergantianBimbinganController::class,'dashboard'])->name('dashboard');
    Route::get('/pergantian',[PergantianBimbinganController::class,'index'])->name('pergantian.index');
    Route::get('/pergantian/{id_pengajuan}',[PergantianBimbinganController::class,'show'])->name('pergantian.show');
    Route::put('/pergantian/{id_pengajuan}/setujui',[PergantianBimbinganController::class,'setujui'])->name('pergantian.setujui');
    Route::put('/pergantian/{id_pengajuan}/tolak',[PergantianBimbinganController::class,'tolak'])->name('pergantian.tolak');
});
Route::middleware('auth')->group(function () {
    Route::get('/notifikasi',[NotifikasiController::class,'index'])->name('notifikasi.index');
    Route::post('/notifikasi/{id}/baca',[NotifikasiController::class,'baca'])->name('notifikasi.baca');
});

Route::middleware('auth')->group(function () {
    Route::get('/dokumen/{id_ver}/preview',[DokumenProposalController::class,'preview'])->name('dokumen.preview');
    Route::get('/dokumen/{id_ver}/download',[DokumenProposalController::class,'download'])->name('dokumen.download');
});