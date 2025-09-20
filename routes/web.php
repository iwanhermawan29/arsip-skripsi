<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\KepalaMailController;
use App\Http\Controllers\MailLogController;
//use Illuminate\Http\Request;


use App\Http\Controllers\DashboardController;  // ← baru

use App\Http\Middleware\CheckRole;

// Public
Route::get('/', fn() => view('welcome'));

// Breeze auth
require __DIR__ . '/auth.php';

// Profile (auth)
Route::middleware('auth')->group(function () {
    // Dashboard tunggal, yang akan memilih view HRD atau Direktur
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Profile Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware(['auth', CheckRole::class . ':admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            // --> route names: admin.mails.index, admin.mails.create, dst.
            Route::resource('mails', MailController::class);
            Route::post('mails/{mail}/archive', [MailController::class, 'archive'])
                ->name('mails.archive');
        });

    Route::middleware(['auth', CheckRole::class . ':pegawai'])
        ->prefix('pegawai')
        ->name('pegawai.')
        ->group(function () {
            // --> route names: pegawai.mails.index, pegawai.mails.create, dst.
            Route::resource('mails', MailController::class)
                ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);
        });

    Route::middleware(['auth', CheckRole::class . ':kepala'])
        ->prefix('kepala')
        ->name('kepala.')
        ->group(function () {

            Route::get('mails/pdf', [KepalaMailController::class, 'pdf'])
                ->name('mails.pdf');
            // --> route names: pegawai.mails.index, pegawai.mails.create, dst.
            Route::resource('mails', KepalaMailController::class)
                ->only(['index', 'show']);
        });
});
