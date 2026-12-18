<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\EkstrakurikulerController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\Admin\BeritaAdminController;
use App\Http\Controllers\Admin\PengumumanAdminController;
use App\Http\Controllers\Admin\PrestasiAdminController;
use App\Http\Controllers\Admin\AgendaAdminController;
use App\Http\Controllers\Admin\VideoAdminController;
use App\Http\Controllers\Admin\GuruAdminController;
use App\Http\Controllers\Admin\EkstrakurikulerAdminController;
use App\Http\Controllers\Admin\FasilitasAdminController;
use App\Http\Controllers\Admin\GaleriAdminController;
use App\Http\Controllers\Admin\KontakAdminController;

// HALAMAN DEPAN
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{id}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/guru-tenaga-kependidikan', [GuruController::class, 'index'])
        ->name('guru.index');

Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
Route::get('/pengumuman/{id}', [PengumumanController::class, 'show'])->name('pengumuman.show');

Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');
Route::get('/agenda/{id}', [AgendaController::class, 'show'])->name('agenda.show');

Route::get('/prestasi', [PrestasiController::class, 'index'])->name('prestasi.index');
Route::get('/prestasi/{id}', [PrestasiController::class, 'show'])->name('prestasi.show');

// HALAMAN DINAMIS
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
Route::view('/profil', 'profil')->name('profil');
Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');
Route::get('/ekstrakurikuler', [EkstrakurikulerController::class, 'index'])->name('ekstrakurikuler');
Route::get('/fasilitas', [FasilitasController::class, 'index'])->name('fasilitas');

// AUTH
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('forgot-password');
Route::post('/forgot-password', [AuthController::class, 'processForgotPassword'])->name('forgot-password.post');

// LOGOUT
Route::get('/logout', [AuthController::class, 'logout'])->name('logout.get');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ADMIN - WAJIB LOGIN
Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {

        Route::get('/', [DashboardAdminController::class, 'index'])->name('dashboard');

        Route::resource('berita', BeritaAdminController::class)->parameter('berita', 'berita');
        Route::resource('pengumuman', PengumumanAdminController::class);
        Route::resource('prestasi', PrestasiAdminController::class);
        Route::resource('agenda', AgendaAdminController::class);
        Route::resource('video', VideoAdminController::class);
        Route::resource('guru', GuruAdminController::class);
        Route::resource('ekstrakurikuler', EkstrakurikulerAdminController::class);
        Route::resource('fasilitas', FasilitasAdminController::class);
        Route::resource('galeri', GaleriAdminController::class);
        Route::resource('kontak', KontakAdminController::class);

    });