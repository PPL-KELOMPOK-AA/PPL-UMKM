<?php

use App\Http\Controllers\Pemerintah\RegulasiController;
use App\Http\Controllers\Umkm\RegulasiController as UmkmRegulasiController;
use App\Http\Controllers\Investor\RegulasiController as InvestorRegulasiController;
use App\Http\Controllers\Auth\InvestorAuthController;
use App\Http\Controllers\Auth\PemerintahAuthController;
use App\Http\Controllers\Auth\UmkmAuthController;
use App\Http\Controllers\Investor\PenawaranController as InvestorPenawaranController;
use App\Http\Controllers\Investor\DashboardController as InvestorDashboardController;
use App\Http\Controllers\Investor\InfografisController as InvestorInfografisController;
use App\Http\Controllers\Investor\ProfilController;
use App\Http\Controllers\Investor\UmkmCompareController;
use App\Http\Controllers\Umkm\InovasiController;
use App\Http\Controllers\Umkm\ChecklistProyekController;
use App\Http\Controllers\Umkm\DashboardController as UmkmDashboardController;
use App\Http\Controllers\Umkm\PenawaranController as UmkmPenawaranController;
use App\Http\Controllers\Umkm\InfografisController;
use App\Http\Controllers\Investor\ProposalController as InvestorProposalController;
use App\Http\Controllers\Pemerintah\VerifikasiController;
use App\Http\Controllers\Pemerintah\VerifikasiUmkmController;
use App\Http\Controllers\Pemerintah\DashboardController as PemerintahDashboardController;
use App\Http\Controllers\Pemerintah\KolaborasiController as PemerintahKolaborasiController;
use App\Http\Controllers\Pemerintah\RiwayatKolaborasiController as PemerintahRiwayatKolaborasiController;
use App\Http\Controllers\Umkm\ProfilController as UmkmProfilController;
use App\Http\Controllers\Umkm\ProposalController as UmkmProposalController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// ========================================== FILE UPLOAD ==========================================

// Dokumen proposal dan gambar inovasi, tetap terbuka walau storage:link belum dijalankan
Route::get('/storage/{path}', function ($path) {
    abort_unless(Storage::disk('public')->exists($path), 404);

    return Storage::disk('public')->response($path);
})->where('path', '(proposals|inovasi)/[A-Za-z0-9._-]+')->name('berkas');

// ========================================== HALAMAN LOGIN ==========================================

Route::get('/', function () {
    return view('auth.login', ['role' => 'investor']);
})->name('login.pilih');

Route::get('/login/umkm', function () {
    return view('auth.login', ['role' => 'umkm']);
})->name('umkm.login');

Route::post('/login/umkm', [UmkmAuthController::class, 'login'])
    ->name('umkm.login.process');

Route::post('/logout/umkm', [UmkmAuthController::class, 'logout'])
    ->name('umkm.logout');

Route::get('/login/investor', function () {
    return view('auth.login', ['role' => 'investor']);
})->name('investor.login');

Route::post('/login/investor', [InvestorAuthController::class, 'login'])
    ->name('investor.login.process');

Route::post('/logout/investor', [InvestorAuthController::class, 'logout'])
    ->name('investor.logout');

Route::get('/login/pemerintah', function () {
    return view('auth.login', ['role' => 'pemerintah']);
})->name('pemerintah.login');

Route::post('/login/pemerintah', [PemerintahAuthController::class, 'login'])
    ->name('pemerintah.login.process');

Route::post('/logout/pemerintah', [PemerintahAuthController::class, 'logout'])
    ->name('pemerintah.logout');

// ========================================== HALAMAN REGISTRASI ==========================================

Route::get('/register/umkm', [UmkmAuthController::class, 'showRegister'])
    ->name('umkm.register');

Route::post('/register/umkm', [UmkmAuthController::class, 'register'])
    ->name('umkm.register.process');

Route::get('/register/investor', [InvestorAuthController::class, 'showRegister'])
    ->name('investor.register');

Route::post('/register/investor', [InvestorAuthController::class, 'register'])
    ->name('investor.register.process');

// ========================================== DASHBOARD ==========================================

Route::get('/umkm/dashboard', [UmkmDashboardController::class, 'index'])
    ->name('umkm.dashboard');

Route::get('/investor/dashboard', [InvestorDashboardController::class, 'index'])
    ->name('investor.dashboard');

Route::get('/pemerintah/dashboard', [PemerintahDashboardController::class, 'index'])
    ->middleware('pemerintah')
    ->name('pemerintah.dashboard');

// ========================================== PROFIL ==========================================

Route::get('/investor/profil', [ProfilController::class, 'index'])
    ->name('investor.profil');

Route::post('/investor/profil', [ProfilController::class, 'update'])
    ->name('investor.profil.update');

Route::post('/investor/akun', [InvestorAuthController::class, 'updateAkun'])
    ->name('investor.akun.update');

Route::get('/umkm/profil', [UmkmProfilController::class, 'index'])
    ->name('umkm.profil');

Route::get('/umkm/profil/edit', [UmkmProfilController::class, 'edit'])
    ->name('umkm.profil.edit');

Route::put('/umkm/profil/update', [UmkmProfilController::class, 'update'])
    ->name('umkm.profil.update');

Route::post('/umkm/akun', [UmkmProfilController::class, 'updateAkun'])
    ->name('umkm.akun.update');

// ========================================== KATALOG INOVASI UMKM ==========================================

Route::prefix('umkm')->name('umkm.')->group(function () {

    Route::get('/inovasi', [InovasiController::class, 'index'])
        ->name('inovasi.index');

    Route::get('/inovasi/create', [InovasiController::class, 'create'])
        ->name('inovasi.create');

    Route::post('/inovasi', [InovasiController::class, 'store'])
        ->name('inovasi.store');

    Route::get('/inovasi/{id}/edit', [InovasiController::class, 'edit'])
        ->name('inovasi.edit');

    Route::put('/inovasi/{id}', [InovasiController::class, 'update'])
        ->name('inovasi.update');

    Route::delete('/inovasi/{id}', [InovasiController::class, 'destroy'])
        ->name('inovasi.destroy');

    // Checklist Program Proyek (untuk Inovasi hasil Proposal yang disetujui Pemerintah)
    Route::get('/inovasi/{id}/checklist', [ChecklistProyekController::class, 'show'])
        ->whereNumber('id')
        ->name('inovasi.checklist');
    Route::post('/inovasi/{id}/checklist/pekerjaan', [ChecklistProyekController::class, 'storePekerjaan'])
        ->whereNumber('id')
        ->name('inovasi.checklist.pekerjaan.store');
    Route::post('/inovasi/{id}/checklist/pekerjaan/{idPekerjaan}/sub', [ChecklistProyekController::class, 'storeSubPekerjaan'])
        ->whereNumber(['id', 'idPekerjaan'])
        ->name('inovasi.checklist.sub.store');
    Route::patch('/inovasi/{id}/checklist/sub/{idSub}/toggle', [ChecklistProyekController::class, 'toggleSubPekerjaan'])
        ->whereNumber(['id', 'idSub'])
        ->name('inovasi.checklist.sub.toggle');
    Route::patch('/inovasi/{id}/checklist/pekerjaan/{idPekerjaan}/toggle', [ChecklistProyekController::class, 'togglePekerjaan'])
        ->whereNumber(['id', 'idPekerjaan'])
        ->name('inovasi.checklist.pekerjaan.toggle');
    Route::delete('/inovasi/{id}/checklist/pekerjaan/{idPekerjaan}', [ChecklistProyekController::class, 'destroyPekerjaan'])
        ->whereNumber(['id', 'idPekerjaan'])
        ->name('inovasi.checklist.pekerjaan.destroy');
    Route::delete('/inovasi/{id}/checklist/sub/{idSub}', [ChecklistProyekController::class, 'destroySubPekerjaan'])
        ->whereNumber(['id', 'idSub'])
        ->name('inovasi.checklist.sub.destroy');
});

// ========================================== PROPOSAL UMKM ==========================================

// ========================================== PROPOSAL UMKM ==========================================

// ========================================== PROPOSAL UMKM ==========================================

// PKS-18: hanya UMKM yang sudah terverifikasi pemerintah yang boleh mengajukan proposal
Route::prefix('umkm')->name('umkm.')->middleware('umkm.verified')->group(function () {

    Route::get('/proposal/create', [UmkmProposalController::class, 'create'])
        ->name('proposal.create');

    Route::post('/proposal/ajukan', [UmkmProposalController::class, 'ajukanProposal'])
        ->name('proposal.ajukan');

    Route::get('/proposal/{id}/revisi', [UmkmProposalController::class, 'revisi'])
        ->whereNumber('id')
        ->name('proposal.revisi');

    Route::put('/proposal/{id}/revisi', [UmkmProposalController::class, 'kirimRevisi'])
        ->whereNumber('id')
        ->name('proposal.kirim-revisi');

    Route::get('/penawaran/{id}/pilih', [UmkmPenawaranController::class, 'pilih'])
        ->name('penawaran.pilih');

    Route::post('/penawaran/{id}/pilih', [UmkmPenawaranController::class, 'store'])
        ->name('penawaran.store');

    // Regulasi UMKM (Read-Only)
    Route::get('/regulasi', [UmkmRegulasiController::class, 'index'])
        ->name('regulasi.index');
    Route::get('/regulasi/{id}', [UmkmRegulasiController::class, 'show'])
        ->whereNumber('id')
        ->name('regulasi.show');

    // Infografis Progres Proyek
    Route::get('/infografis', [InfografisController::class, 'index'])
        ->name('infografis.index');

    // Riwayat Pengajuan Proposal
    Route::get('/riwayat', [UmkmProposalController::class, 'riwayat'])
        ->name('riwayat.index');

    Route::get('/riwayat/{id}', [UmkmProposalController::class, 'showRiwayat'])
        ->name('riwayat.show');
});

// ========================================== MENILAI DAN MEMBANDINGKAN UMKM ==========================================

Route::prefix('investor')->name('investor.')->group(function () {

    Route::get('/umkm-compare', [UmkmCompareController::class, 'index'])
        ->name('umkm.compare.index');

    Route::post('/umkm-compare', [UmkmCompareController::class, 'compare'])
        ->name('umkm.compare');
});

// ========================================== PROPOSAL INVESTOR ==========================================

Route::prefix('investor')->name('investor.')->group(function () {

    Route::get('/proposal', [InvestorProposalController::class, 'index'])
        ->name('proposal');

    Route::get('/proposal/{id}', [InvestorProposalController::class, 'show'])
        ->whereNumber('id')
        ->name('proposal.show');

    Route::get('/proposal/create', [InvestorProposalController::class, 'create'])
        ->name('proposal.create');

    Route::post('/proposal/ajukan', [InvestorProposalController::class, 'ajukanProposal'])
        ->name('proposal.ajukan');

    Route::get('/proposal/{id}/penawaran', [InvestorPenawaranController::class, 'create'])
        ->name('penawaran.create');

    Route::post('/proposal/{id}/penawaran', [InvestorPenawaranController::class, 'store'])
        ->name('penawaran.store');

    Route::get('/penawaran', [InvestorPenawaranController::class, 'index'])
        ->name('penawaran.index');

    // Regulasi Investor (Read-Only)
    Route::get('/regulasi', [InvestorRegulasiController::class, 'index'])
        ->name('regulasi.index');
    Route::get('/regulasi/{id}', [InvestorRegulasiController::class, 'show'])
        ->whereNumber('id')
        ->name('regulasi.show');

    // Infografis Progres Proyek (Read-Only untuk Investor)
    Route::get('/infografis', [InvestorInfografisController::class, 'index'])
        ->name('infografis.index');
    Route::get('/infografis/{id}', [InvestorInfografisController::class, 'show'])
        ->whereNumber('id')
        ->name('infografis.show');
    Route::post('/infografis/{id}/rating', [InvestorInfografisController::class, 'storeRating'])
        ->whereNumber('id')
        ->name('infografis.rating.store');
});

// ========================================== PEMERINTAH (VERIFIKASI & REGULASI) ==========================================

Route::prefix('pemerintah')->name('pemerintah.')->middleware('pemerintah')->group(function () {

    Route::get('/verifikasi/investor', [VerifikasiController::class, 'indexInvestor'])
        ->name('verifikasi.investor.index');

    Route::get('/verifikasi/investor/{id}', [VerifikasiController::class, 'showInvestor'])
        ->name('verifikasi.investor.show');

    Route::put('/verifikasi/investor/{id}', [VerifikasiController::class, 'verifikasiInvestor'])
        ->name('verifikasi.investor.update');

    // Verifikasi UMKM (PKS-18)
    Route::get('/verifikasi/umkm', [VerifikasiUmkmController::class, 'index'])
        ->name('umkm.index');
    Route::get('/verifikasi/umkm/{id}', [VerifikasiUmkmController::class, 'show'])
        ->name('umkm.show');
    Route::put('/verifikasi/umkm/{id}', [VerifikasiUmkmController::class, 'updateStatus'])
        ->name('umkm.update');

    // Pantau Kolaborasi (SCRUM-18)
    Route::get('/kolaborasi', [PemerintahKolaborasiController::class, 'index'])
        ->name('kolaborasi.index');

    // Tinjau Kesesuaian & Kepatuhan Kolaborasi (FR-16 / SCRUM-22)   
    Route::get('/kolaborasi/{id}', [PemerintahKolaborasiController::class, 'show'])
        ->whereNumber('id')
        ->name('kolaborasi.show');
    Route::put('/kolaborasi/{id}/tinjau', [PemerintahKolaborasiController::class, 'tinjau'])
        ->whereNumber('id')
        ->name('kolaborasi.tinjau');

    // Riwayat Aktivitas Kolaborasi (SCRUM-19)
    Route::get('/riwayat', [PemerintahRiwayatKolaborasiController::class, 'index'])
        ->name('riwayat.index');

    // Kelola Regulasi (FR-15 / SCRUM-21)
    Route::resource('regulasi', RegulasiController::class);
});
