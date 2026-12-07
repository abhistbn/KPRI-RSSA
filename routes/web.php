<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\DetailAnggotaController;
use App\Http\Controllers\PenutupanAnggotaController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\GolonganPegawaiController;
use App\Http\Controllers\KelompokController;
use App\Http\Controllers\SatuanKerjaController;
use App\Http\Controllers\KodeRekeningController;
use App\Http\Controllers\PengaturanTransaksiController;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\TambahSimpananController;
use App\Http\Controllers\DetailSimpananAnggotaController;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});

Route::middleware('auth')->group(function () {
    // Dashboard
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Anggota
    Route::get('/anggota', [AnggotaController::class, 'index'])
        ->name('anggota');

    Route::post('/anggota/filter', [AnggotaController::class, 'filter'])
        ->name('anggota.filter');

    Route::get('/anggota/tambah', [AnggotaController::class, 'create'])
        ->name('anggota.create');

    Route::post('/anggota', [AnggotaController::class, 'store'])
        ->name('anggota.store');

    Route::get('/anggota/{id}', [DetailAnggotaController::class, 'show'])
        ->whereNumber('id')
        ->name('anggota.detail');

    Route::get('/anggota/{id}/edit', [AnggotaController::class, 'edit'])
        ->whereNumber('id')
        ->name('anggota.edit');

    Route::put('/anggota/{id}', [AnggotaController::class, 'update'])
        ->whereNumber('id')
        ->name('anggota.update');

    Route::post('/anggota/{id}/penutupan', [PenutupanAnggotaController::class, 'store'])
        ->name('anggota.penutupan');

    //Pengaturan
    Route::view('/pengaturan', 'Pengaturan.index')
        ->name('pengaturan.index');

    // Pengaturan - Status Anggota
    Route::get('/pengaturan/status-anggota', [
        PengaturanController::class,
        'index'
    ])->name('pengaturan.status-anggota');

    Route::post('/pengaturan/status-anggota', [
        PengaturanController::class,
        'store'
    ])->name('pengaturan.status-anggota.store');

    Route::put('/pengaturan/status-anggota/{id}', [
        PengaturanController::class,
        'update'
    ])->whereNumber('id')->name('pengaturan.status-anggota.update');

    Route::delete('/pengaturan/status-anggota/{id}', [
        PengaturanController::class,
        'destroy'
    ])->whereNumber('id')->name('pengaturan.status-anggota.destroy');

    // Pengaturan - Golongan Pegawai
    Route::get('/pengaturan/golongan-pegawai', [GolonganPegawaiController::class, 'index'])
        ->name('pengaturan.golongan-pegawai');

    Route::post('/pengaturan/golongan-pegawai', [GolonganPegawaiController::class, 'store'])
        ->name('pengaturan.golongan-pegawai.store');

    Route::put('/pengaturan/golongan-pegawai/{id}', [GolonganPegawaiController::class, 'update'])
        ->whereNumber('id')
        ->name('pengaturan.golongan-pegawai.update');

    Route::delete('/pengaturan/golongan-pegawai/{id}', [GolonganPegawaiController::class, 'destroy'])
        ->whereNumber('id')
        ->name('pengaturan.golongan-pegawai.destroy');

    // Pengaturan - Kelompok
    Route::get('/pengaturan/kelompok', [KelompokController::class, 'index'])
        ->name('pengaturan.kelompok');

    Route::post('/pengaturan/kelompok', [KelompokController::class, 'store'])
        ->name('pengaturan.kelompok.store');

    Route::put('/pengaturan/kelompok/{id}', [KelompokController::class, 'update'])
        ->whereNumber('id')
        ->name('pengaturan.kelompok.update');

    Route::delete('/pengaturan/kelompok/{id}', [KelompokController::class, 'destroy'])
        ->whereNumber('id')
        ->name('pengaturan.kelompok.destroy');

    // Pengaturan - Satuan Kerja
    Route::get('/pengaturan/satuan-kerja', [SatuanKerjaController::class, 'index'])
        ->name('pengaturan.satuan-kerja');

    Route::post('/pengaturan/satuan-kerja', [SatuanKerjaController::class, 'store'])
        ->name('pengaturan.satuan-kerja.store');

    Route::put('/pengaturan/satuan-kerja/{id}', [SatuanKerjaController::class, 'update'])
        ->whereNumber('id')
        ->name('pengaturan.satuan-kerja.update');

    Route::delete('/pengaturan/satuan-kerja/{id}', [SatuanKerjaController::class, 'destroy'])
        ->whereNumber('id')
        ->name('pengaturan.satuan-kerja.destroy');

    // Pengaturan - Kode Rekening
    Route::get('/pengaturan/kode-rekening', [KodeRekeningController::class, 'index'])
        ->name('pengaturan.kode-rekening');

    Route::post('/pengaturan/kode-rekening', [KodeRekeningController::class, 'store'])
        ->name('pengaturan.kode-rekening.store');

    Route::put('/pengaturan/kode-rekening/{id}', [KodeRekeningController::class, 'update'])
        ->whereNumber('id')
        ->name('pengaturan.kode-rekening.update');

    Route::delete('/pengaturan/kode-rekening/{id}', [KodeRekeningController::class, 'destroy'])
        ->whereNumber('id')
        ->name('pengaturan.kode-rekening.destroy');

    // Pengaturan - Transaksi

    Route::get('/pengaturan/jenis-transaksi', [PengaturanTransaksiController::class, 'index'])
        ->name('pengaturan.jenis-transaksi');

    Route::post('/pengaturan/jenis-transaksi', [PengaturanTransaksiController::class, 'store'])
        ->name('pengaturan.jenis-transaksi.store');

    Route::put('/pengaturan/jenis-transaksi/{id}', [PengaturanTransaksiController::class, 'update'])
        ->whereNumber('id')
        ->name('pengaturan.jenis-transaksi.update');

    Route::delete('/pengaturan/jenis-transaksi/{id}', [PengaturanTransaksiController::class, 'destroy'])
        ->whereNumber('id')
        ->name('pengaturan.jenis-transaksi.destroy');

    // Simpanan
    Route::get('/simpanan', [SimpananController::class, 'index'])
        ->name('simpanan.index');

    Route::get('/simpanan/tambah', [TambahSimpananController::class, 'index'])
        ->name('simpanan.tambah');

    Route::get('/simpanan/cari-anggota', [TambahSimpananController::class, 'cariAnggota'])
        ->name('simpanan.cari-anggota');

    Route::post('/simpanan', [SimpananController::class, 'store'])
        ->name('simpanan.store');

    // Pinjaman
    Route::get('/pinjaman', [PinjamanController::class, 'index'])
        ->name('pinjaman.index');

    Route::get('/pinjaman/tambah', [PinjamanController::class, 'create'])
        ->name('pinjaman.create');

    Route::get('/pinjaman/cari-anggota', [PinjamanController::class, 'cariAnggota'])
        ->name('pinjaman.cari-anggota');

    Route::post('/pinjaman', [PinjamanController::class, 'store'])
        ->name('pinjaman.store');

    Route::get('/pinjaman/{id}', [PinjamanController::class, 'show'])
        ->whereNumber('id')
        ->name('pinjaman.show');

    Route::post('/pinjaman/{id}/angsuran/{angsuranId}/bayar', [PinjamanController::class, 'bayarAngsuran'])
        ->whereNumber('id')
        ->whereNumber('angsuranId')
        ->name('pinjaman.angsuran.bayar');
});
