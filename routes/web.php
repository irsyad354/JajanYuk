<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\PengajuanController as AdminPengajuanController;
use App\Http\Controllers\Admin\PenggunaController as AdminPenggunaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\RatingController as CustomerRatingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Pemilik\DashboardController as PemilikDashboardController;
use App\Http\Controllers\Pemilik\FotoTempatController as PemilikFotoTempatController;
use App\Http\Controllers\Pemilik\JamBukaController as PemilikJamBukaController;
use App\Http\Controllers\Pemilik\MenuController as PemilikMenuController;
use App\Http\Controllers\Pemilik\PengajuanController as PemilikPengajuanController;
use App\Http\Controllers\Pemilik\TempatMakanController as PemilikTempatMakanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - JajanYuk
|--------------------------------------------------------------------------
|
| Routing fondasi untuk Website Rekomendasi Tempat Makan Sekitar UMS.
| Rute dipisahkan secara rapi untuk Publik, Customer, Pemilik Toko, dan Admin.
|
*/

// --- 1. RUTE PUBLIK (Dapat diakses tanpa login) ---
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/login', fn () => redirect()->route('auth.select-role'))->name('login');
Route::get('/tempat-makan/{slug}', [HomeController::class, 'detail'])->name('tempat-makan.detail');

// --- 2. RUTE AUTENTIKASI ---
Route::prefix('auth')->name('auth.')->group(function (): void {
    // Halaman pemilih peran login
    Route::get('/pilih-peran', [AuthController::class, 'selectRole'])->name('select-role');

    // Autentikasi Customer
    Route::prefix('customer')->name('customer.')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showCustomerLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'loginCustomer'])->name('login.submit');
        Route::get('/register', [AuthController::class, 'showCustomerRegister'])->name('register');
        Route::post('/register', [AuthController::class, 'registerCustomer'])->name('register.submit');
    });

    // Autentikasi Pemilik Toko
    Route::prefix('pemilik')->name('pemilik.')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showPemilikLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'loginPemilik'])->name('login.submit');
        Route::get('/register', [AuthController::class, 'showPemilikRegister'])->name('register');
        Route::post('/register', [AuthController::class, 'registerPemilik'])->name('register.submit');
    });

    // Autentikasi Admin (tanpa registrasi publik)
    Route::prefix('admin')->name('admin.')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showAdminLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'loginAdmin'])->name('login.submit');
    });
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// --- 3. RUTE KHUSUS CUSTOMER (Middleware: role:customer) ---
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function (): void {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
    Route::post('/menu/{menu}/rating', [CustomerRatingController::class, 'store'])->name('rating.store');
    Route::delete('/rating/{rating}', [CustomerRatingController::class, 'destroy'])->name('rating.destroy');
});

// --- 4. RUTE KHUSUS PEMILIK TOKO (Middleware: role:pemilik_toko) ---
Route::middleware(['auth', 'role:pemilik_toko'])->prefix('pemilik')->name('pemilik.')->group(function (): void {
    Route::get('/dashboard', [PemilikDashboardController::class, 'index'])->name('dashboard');

    // CRUD Tempat Makan & Manajemen Status Draft
    Route::resource('tempat-makan', PemilikTempatMakanController::class)
        ->parameters(['tempat-makan' => 'tempatMakan']);
    Route::patch('/tempat-makan/{tempatMakan}/status', [PemilikTempatMakanController::class, 'updateStatus'])
        ->name('tempat-makan.status');

    // Upload & Pengelolaan Galeri Foto Tempat Makan (foto_tempat)
    Route::prefix('tempat-makan/{tempatMakan}/galeri')->name('tempat-makan.galeri.')->group(function (): void {
        Route::get('/', [PemilikFotoTempatController::class, 'index'])->name('index');
        Route::post('/', [PemilikFotoTempatController::class, 'store'])->name('store');
        Route::patch('/{foto}', [PemilikFotoTempatController::class, 'update'])->name('update');
        Route::patch('/{foto}/utama', [PemilikFotoTempatController::class, 'setUtama'])->name('utama');
        Route::delete('/{foto}', [PemilikFotoTempatController::class, 'destroy'])->name('destroy');
    });

    // CRUD Menu Pemilik Toko
    Route::resource('menu', PemilikMenuController::class)->except(['show']);
    Route::patch('/menu/{menu}/toggle-ketersediaan', [PemilikMenuController::class, 'toggleKetersediaan'])
        ->name('menu.toggle');

    // Jam Operasional & Pengajuan (feature/jam-pengajuan)
    Route::get('/pengajuan', [PemilikPengajuanController::class, 'index'])->name('pengajuan.index');
    Route::post('/tempat-makan/{tempatMakan}/pengajuan', [PemilikPengajuanController::class, 'store'])->name('pengajuan.store');
    Route::get('/tempat-makan/{tempatMakan}/jam-buka', [PemilikJamBukaController::class, 'edit'])->name('jam-buka.edit');
    Route::put('/tempat-makan/{tempatMakan}/jam-buka', [PemilikJamBukaController::class, 'update'])->name('jam-buka.update');
});

// --- 5. RUTE KHUSUS ADMINISTRATOR (Middleware: role:admin) ---
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Kategori & Menu (feature/menu-rating)
    Route::resource('kategori', AdminKategoriController::class)->except(['show']);
    Route::resource('menu', AdminMenuController::class)->except(['show']);

    // Verifikasi Pengajuan & Manajemen Pengguna (feature/jam-pengajuan)
    Route::get('/pengajuan', [AdminPengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/{pengajuan}', [AdminPengajuanController::class, 'show'])->name('pengajuan.show');
    Route::post('/pengajuan/{pengajuan}/setujui', [AdminPengajuanController::class, 'setujui'])->name('pengajuan.setujui');
    Route::post('/pengajuan/{pengajuan}/tolak', [AdminPengajuanController::class, 'tolak'])->name('pengajuan.tolak');
    Route::resource('pengguna', AdminPenggunaController::class)->except(['show'])->parameters(['pengguna' => 'pengguna']);
});