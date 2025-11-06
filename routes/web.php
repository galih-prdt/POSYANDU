<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BalitaController;
use App\Http\Controllers\IbuHamilController;
use App\Http\Controllers\PemeriksaanBalitaController;
use App\Http\Controllers\PemeriksaanIbuHamilController;
use App\Http\Controllers\KegiatanPosyanduController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LansiaController;
use App\Http\Controllers\PemeriksaanLansiaController;




/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:petugas'])->group(function () {
    // === User Management ===
    Route::get('user', [UserController::class, 'index'])->name('user.index');
    Route::get('user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('user', [UserController::class, 'store'])->name('user.store');
    Route::get('user/{user}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('user/{user}', [UserController::class, 'update'])->name('user.update');
    Route::delete('user/{user}', [UserController::class, 'destroy'])->name('user.destroy');

    // === Balita ===
    Route::get('balita/create', [BalitaController::class, 'create'])->name('balita.create');
    Route::post('balita', [BalitaController::class, 'store'])->name('balita.store');
    Route::get('balita/{balita}/edit', [BalitaController::class, 'edit'])->name('balita.edit');
    Route::put('balita/{balita}', [BalitaController::class, 'update'])->name('balita.update');
    Route::delete('balita/{balita}', [BalitaController::class, 'destroy'])->name('balita.destroy');

    // === Ibu Hamil ===
    Route::get('ibu_hamil/create', [IbuHamilController::class, 'create'])->name('ibu_hamil.create');
    Route::post('ibu_hamil', [IbuHamilController::class, 'store'])->name('ibu_hamil.store');
    Route::get('ibu_hamil/{ibu_hamil}/edit', [IbuHamilController::class, 'edit'])->name('ibu_hamil.edit');
    Route::put('ibu_hamil/{ibu_hamil}', [IbuHamilController::class, 'update'])->name('ibu_hamil.update');
    Route::delete('ibu_hamil/{ibu_hamil}', [IbuHamilController::class, 'destroy'])->name('ibu_hamil.destroy');

    // === Pemeriksaan Balita ===
    Route::get('pemeriksaan_balita/create', [PemeriksaanBalitaController::class, 'create'])->name('pemeriksaan_balita.create');
    Route::post('pemeriksaan_balita', [PemeriksaanBalitaController::class, 'store'])->name('pemeriksaan_balita.store');
    Route::get('pemeriksaan_balita/{id}/edit', [PemeriksaanBalitaController::class, 'edit'])->name('pemeriksaan_balita.edit');
    Route::put('pemeriksaan_balita/{id}', [PemeriksaanBalitaController::class, 'update'])->name('pemeriksaan_balita.update');
    Route::delete('pemeriksaan_balita/{id}', [PemeriksaanBalitaController::class, 'destroy'])->name('pemeriksaan_balita.destroy');

    // === Pemeriksaan Ibu Hamil ===
    Route::get('pemeriksaan_ibu_hamil/create', [PemeriksaanIbuHamilController::class, 'create'])->name('pemeriksaan_ibu_hamil.create');
    Route::post('pemeriksaan_ibu_hamil', [PemeriksaanIbuHamilController::class, 'store'])->name('pemeriksaan_ibu_hamil.store');
    Route::get('pemeriksaan_ibu_hamil/{id}/edit', [PemeriksaanIbuHamilController::class, 'edit'])->name('pemeriksaan_ibu_hamil.edit');
    Route::put('pemeriksaan_ibu_hamil/{id}', [PemeriksaanIbuHamilController::class, 'update'])->name('pemeriksaan_ibu_hamil.update');
    Route::delete('pemeriksaan_ibu_hamil/{id}', [PemeriksaanIbuHamilController::class, 'destroy'])->name('pemeriksaan_ibu_hamil.destroy');

    // === Kegiatan Posyandu ===
    Route::get('kegiatan_posyandu/create', [KegiatanPosyanduController::class, 'create'])->name('kegiatan_posyandu.create');
    Route::post('kegiatan_posyandu', [KegiatanPosyanduController::class, 'store'])->name('kegiatan_posyandu.store');
    Route::get('kegiatan_posyandu/{id}/edit', [KegiatanPosyanduController::class, 'edit'])->name('kegiatan_posyandu.edit');
    Route::put('kegiatan_posyandu/{id}', [KegiatanPosyanduController::class, 'update'])->name('kegiatan_posyandu.update');
    Route::delete('kegiatan_posyandu/{id}', [KegiatanPosyanduController::class, 'destroy'])->name('kegiatan_posyandu.destroy');

    // === Lansia ===
    Route::get('lansia', [LansiaController::class, 'index'])->name('lansia.index');
    Route::get('lansia/create', [LansiaController::class, 'create'])->name('lansia.create');
    Route::post('lansia', [LansiaController::class, 'store'])->name('lansia.store');
    Route::get('lansia/{id}/edit', [LansiaController::class, 'edit'])->name('lansia.edit');
    Route::put('lansia/{id}', [LansiaController::class, 'update'])->name('lansia.update');
    Route::delete('lansia/{id}', [LansiaController::class, 'destroy'])->name('lansia.destroy');

    // === Pemeriksaan Lansia ===
    Route::get('pemeriksaan_lansia', [PemeriksaanLansiaController::class, 'index'])->name('pemeriksaan_lansia.index');
    Route::get('pemeriksaan_lansia/create', [PemeriksaanLansiaController::class, 'create'])->name('pemeriksaan_lansia.create');
    Route::post('pemeriksaan_lansia', [PemeriksaanLansiaController::class, 'store'])->name('pemeriksaan_lansia.store');
    Route::get('pemeriksaan_lansia/{id}/edit', [PemeriksaanLansiaController::class, 'edit'])->name('pemeriksaan_lansia.edit');
    Route::put('pemeriksaan_lansia/{id}', [PemeriksaanLansiaController::class, 'update'])->name('pemeriksaan_lansia.update');
    Route::delete('pemeriksaan_lansia/{id}', [PemeriksaanLansiaController::class, 'destroy'])->name('pemeriksaan_lansia.destroy');

    // export data all
    Route::get('/balita/export/pdf', [BalitaController::class, 'exportPdf'])->name('balita.export.pdf');
    Route::get('/ibu-hamil/export/pdf', [IbuHamilController::class, 'exportPdf'])->name('ibu_hamil.export.pdf');
    Route::get('/lansia/export/pdf', [LansiaController::class, 'exportPdf'])->name('lansia.export.pdf');
    Route::get('/pemeriksaan-balita/export/pdf', [PemeriksaanBalitaController::class, 'exportPdf'])->name('pemeriksaan_balita.export.pdf');
    Route::get('/pemeriksaan-ibu-hamil/export/pdf', [PemeriksaanIbuHamilController::class, 'exportPdf'])->name('pemeriksaan_ibu_hamil.export.pdf');
    Route::get('/pemeriksaan-lansia/export/pdf', [PemeriksaanLansiaController::class, 'exportPdf'])->name('pemeriksaan_lansia.export.pdf');

    // export data data
    Route::get('/pemeriksaan-lansia/{id}/export-pdf', [PemeriksaanLansiaController::class, 'exportSinglePdf'])->name('pemeriksaan_lansia.export.single');
    Route::get('/pemeriksaan-ibu-hamil/{id}/export-pdf', [PemeriksaanIbuHamilController::class, 'exportSinglePdf'])->name('pemeriksaan_ibu_hamil.export.single');
    Route::get('/pemeriksaan-balita/{id}/export-pdf', [PemeriksaanBalitaController::class, 'exportSinglePdf'])->name('pemeriksaan_balita.export.single');
    Route::get('/balita/{id}/export', [BalitaController::class, 'exportSinglePdf'])->name('balita.export.single');
    Route::get('/ibu-hamil/{id}/export', [IbuHamilController::class, 'exportSinglePdf'])->name('ibu_hamil.export.single');
    Route::get('/lansia/{id}/export', [LansiaController::class, 'exportSinglePdf'])->name('lansia.export.single');
});

Route::middleware(['auth', 'role:petugas,warga'])->group(function () {
    Route::get('balita', [BalitaController::class, 'index'])->name('balita.index');
    Route::get('ibu_hamil', [IbuHamilController::class, 'index'])->name('ibu_hamil.index');
    Route::get('pemeriksaan_balita', [PemeriksaanBalitaController::class, 'index'])->name('pemeriksaan_balita.index');
    Route::get('pemeriksaan_ibu_hamil', [PemeriksaanIbuHamilController::class, 'index'])->name('pemeriksaan_ibu_hamil.index');
    Route::get('kegiatan_posyandu', [KegiatanPosyanduController::class, 'index'])->name('kegiatan_posyandu.index');
    Route::get('kegiatan_posyandu/{id}', [KegiatanPosyanduController::class, 'show'])->name('kegiatan_posyandu.show');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'role:warga'])->group(function () {
    Route::get('/pemeriksaan/balita', [DashboardController::class, 'pemeriksaanBalita'])->name('frontend.pemeriksaan.balita');
    Route::get('/pemeriksaan/ibu-hamil', [DashboardController::class, 'pemeriksaanIbuHamil'])->name('frontend.pemeriksaan.ibu_hamil');
    Route::get('/pemeriksaan/lansia', [DashboardController::class, 'pemeriksaanLansia'])->name('frontend.pemeriksaan.lansia');
});


