<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\ProfilController;

// Halaman untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.attempt');

    // Registrasi (Tugas 2)
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.attempt');
});

// Halaman yang wajib login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');

    // Ganti Password (Tugas 3 - Pengayaan)
    Route::get('/change-password', [AuthController::class, 'showChangePassword'])->name('password.change');
    Route::put('/change-password', [AuthController::class, 'changePassword'])->name('password.update');

    // Profil sendiri: semua level (Jobsheet 08 Praktikum 6)
    Route::prefix('profil')->name('profil.')->controller(ProfilController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::put('/', 'update')->name('update');
        Route::delete('/foto', 'destroyFoto')->name('foto.destroy');
        Route::put('/password', 'password')->name('password');
    });

    Route::middleware('authorize:ADM')
        ->prefix('level')->name('level.')->controller(LevelController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/list', 'list')->name('list');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}', 'show')->whereNumber('id')->name('show');
            Route::get('/{id}/edit', 'edit')->whereNumber('id')->name('edit');
            Route::put('/{id}', 'update')->whereNumber('id')->name('update');
            Route::delete('/{id}', 'destroy')->whereNumber('id')->name('destroy');

            // AJAX Modal (Jobsheet 06)
            Route::get('/check_kode', 'check_kode')->name('check_kode');
            Route::get('/create_ajax', 'create_ajax')->name('create_ajax');
            Route::post('/ajax', 'store_ajax')->name('store_ajax');
            Route::get('/{id}/show_ajax', 'show_ajax')->whereNumber('id')->name('show_ajax');
            Route::get('/{id}/edit_ajax', 'edit_ajax')->whereNumber('id')->name('edit_ajax');
            Route::put('/{id}/update_ajax', 'update_ajax')->whereNumber('id')->name('update_ajax');
            Route::delete('/{id}/delete_ajax', 'delete_ajax')->whereNumber('id')->name('delete_ajax');
        });

    Route::middleware('authorize:ADM')
        ->prefix('kategori')->name('kategori.')->controller(KategoriController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/list', 'list')->name('list');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}', 'show')->whereNumber('id')->name('show');
            Route::get('/{id}/edit', 'edit')->whereNumber('id')->name('edit');
            Route::put('/{id}', 'update')->whereNumber('id')->name('update');
            Route::delete('/{id}', 'destroy')->whereNumber('id')->name('destroy');

            // AJAX Modal (Jobsheet 06)
            Route::get('/check_kode', 'check_kode')->name('check_kode');
            Route::get('/create_ajax', 'create_ajax')->name('create_ajax');
            Route::post('/ajax', 'store_ajax')->name('store_ajax');
            Route::get('/{id}/show_ajax', 'show_ajax')->whereNumber('id')->name('show_ajax');
            Route::get('/{id}/edit_ajax', 'edit_ajax')->whereNumber('id')->name('edit_ajax');
            Route::put('/{id}/update_ajax', 'update_ajax')->whereNumber('id')->name('update_ajax');
            Route::delete('/{id}/delete_ajax', 'delete_ajax')->whereNumber('id')->name('delete_ajax');
        });

    Route::middleware('authorize:ADM')
        ->prefix('supplier')->name('supplier.')->controller(SupplierController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/list', 'list')->name('list');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}', 'show')->whereNumber('id')->name('show');
            Route::get('/{id}/edit', 'edit')->whereNumber('id')->name('edit');
            Route::put('/{id}', 'update')->whereNumber('id')->name('update');
            Route::delete('/{id}', 'destroy')->whereNumber('id')->name('destroy');

            // AJAX Modal (Jobsheet 06)
            Route::get('/check_kode', 'check_kode')->name('check_kode');
            Route::get('/create_ajax', 'create_ajax')->name('create_ajax');
            Route::post('/ajax', 'store_ajax')->name('store_ajax');
            Route::get('/{id}/show_ajax', 'show_ajax')->whereNumber('id')->name('show_ajax');
            Route::get('/{id}/edit_ajax', 'edit_ajax')->whereNumber('id')->name('edit_ajax');
            Route::put('/{id}/update_ajax', 'update_ajax')->whereNumber('id')->name('update_ajax');
            Route::delete('/{id}/delete_ajax', 'delete_ajax')->whereNumber('id')->name('delete_ajax');
        });

    Route::middleware('authorize:ADM')
        ->prefix('user')->name('user.')->controller(UserController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/list', 'list')->name('list');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}', 'show')->whereNumber('id')->name('show');
            Route::get('/{id}/edit', 'edit')->whereNumber('id')->name('edit');
            Route::put('/{id}', 'update')->whereNumber('id')->name('update');
            Route::delete('/{id}', 'destroy')->whereNumber('id')->name('destroy');

            // AJAX Modal (Jobsheet 06 - Praktikum 4, 5, 6)
            Route::get('/check_username', 'check_username')->name('check_username');
            Route::get('/create_ajax', 'create_ajax')->name('create_ajax');
            Route::post('/ajax', 'store_ajax')->name('store_ajax');
            Route::get('/{id}/show_ajax', 'show_ajax')->whereNumber('id')->name('show_ajax');
            Route::get('/{id}/edit_ajax', 'edit_ajax')->whereNumber('id')->name('edit_ajax');
            Route::put('/{id}/update_ajax', 'update_ajax')->whereNumber('id')->name('update_ajax');
            Route::delete('/{id}/delete_ajax', 'delete_ajax')->whereNumber('id')->name('delete_ajax');
        });

    Route::middleware('authorize:ADM,MNG')
        ->prefix('barang')->name('barang.')->controller(BarangController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/list', 'list')->name('list');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}', 'show')->whereNumber('id')->name('show');
            Route::get('/{id}/edit', 'edit')->whereNumber('id')->name('edit');
            Route::put('/{id}', 'update')->whereNumber('id')->name('update');
            Route::delete('/{id}', 'destroy')->whereNumber('id')->name('destroy');

            // AJAX Modal (Jobsheet 06)
            Route::get('/check_kode', 'check_kode')->name('check_kode');
            Route::get('/create_ajax', 'create_ajax')->name('create_ajax');
            Route::post('/ajax', 'store_ajax')->name('store_ajax');
            Route::get('/{id}/show_ajax', 'show_ajax')->whereNumber('id')->name('show_ajax');
            Route::get('/{id}/edit_ajax', 'edit_ajax')->whereNumber('id')->name('edit_ajax');
            Route::put('/{id}/update_ajax', 'update_ajax')->whereNumber('id')->name('update_ajax');
            Route::delete('/{id}/delete_ajax', 'delete_ajax')->whereNumber('id')->name('delete_ajax');

            // Import dan export (Jobsheet 08)
            Route::get('/import', 'import')->name('import');
            Route::post('/import_ajax', 'import_ajax')->name('import_ajax');
            Route::get('/template', 'template')->name('template');
            Route::get('/export_excel', 'export_excel')->name('export_excel');
            Route::get('/export_pdf', 'export_pdf')->name('export_pdf');
        });

    Route::get('/kategori/sql', function () {
        return DB::table('m_barang')
            ->orderBy('harga_jual', 'desc')
            ->limit(5)
            ->toRawSql();
    });
});

Route::fallback(function () {
    return 'Halaman tidak ditemukan';
});