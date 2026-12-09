<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\BracketController as AdminBracketController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\SubmissionController as AdminSubmissionController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventSubmissionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\StatusCheckController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/event/{event:slug}', [EventController::class, 'show'])->name('events.show');

Route::get('/event/{event:slug}/daftar', [RegistrationController::class, 'create'])->name('events.register.create');
Route::post('/event/{event:slug}/daftar', [RegistrationController::class, 'store'])
    ->middleware('throttle:public-submission')
    ->name('events.register.store');
Route::get('/pendaftaran/{kode}/berhasil', [RegistrationController::class, 'success'])->name('registrations.success');

Route::get('/cek-status', [StatusCheckController::class, 'index'])
    ->middleware('throttle:status-lookup')
    ->name('status.index');
Route::post('/cek-status/unggah-bukti', [StatusCheckController::class, 'uploadProof'])
    ->middleware('throttle:public-submission')
    ->name('status.upload-proof');

Route::get('/ajukan-event', [EventSubmissionController::class, 'create'])->name('submit-event.create');
Route::post('/ajukan-event', [EventSubmissionController::class, 'store'])
    ->middleware('throttle:public-submission')
    ->name('submit-event.store');
Route::get('/ajukan-event/terkirim', [EventSubmissionController::class, 'submitted'])->name('submit-event.submitted');

Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/syarat-ketentuan', [PageController::class, 'terms'])->name('terms');

// Media publik aman (hanya posters & qris; bukti bayar tetap privat untuk admin)
Route::get('/media/{folder}/{filename}', [MediaController::class, 'show'])
    ->where('folder', 'posters|qris')
    ->name('media.show');

// Redirect /dashboard bawaan Breeze dan alias umum ke panel admin / login
Route::get('/dashboard', fn () => redirect()->route('admin.dashboard'))
    ->middleware(['auth'])
    ->name('dashboard');
Route::redirect('/admin/login', '/login');
Route::redirect('/masuk', '/login');
Route::redirect('/admin/dashboard', '/admin');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Panel Admin (wajib login + role admin)
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/pengajuan', [AdminSubmissionController::class, 'index'])->name('submissions.index');
        Route::post('/pengajuan/{event}/setujui', [AdminSubmissionController::class, 'approve'])->name('submissions.approve');
        Route::post('/pengajuan/{event}/tolak', [AdminSubmissionController::class, 'reject'])->name('submissions.reject');

        Route::get('/event', [AdminEventController::class, 'index'])->name('events.index');
        Route::get('/event/buat', [AdminEventController::class, 'create'])->name('events.create');
        Route::post('/event', [AdminEventController::class, 'store'])->name('events.store');
        Route::get('/event/{event}/sunting', [AdminEventController::class, 'edit'])->name('events.edit');
        Route::put('/event/{event}', [AdminEventController::class, 'update'])->name('events.update');
        Route::post('/event/{event}/toggle-daftar', [AdminEventController::class, 'toggleRegistration'])->name('events.toggle-registration');
        Route::delete('/event/{event}', [AdminEventController::class, 'destroy'])->name('events.destroy');

        Route::get('/event/{event}/peserta', [AdminRegistrationController::class, 'index'])->name('registrations.index');
        Route::get('/event/{event}/peserta/ekspor', [AdminRegistrationController::class, 'exportCsv'])->name('registrations.export');
        Route::post('/peserta/{registration}/verifikasi', [AdminRegistrationController::class, 'verify'])->name('registrations.verify');
        Route::post('/peserta/{registration}/tolak', [AdminRegistrationController::class, 'reject'])->name('registrations.reject');
        Route::get('/peserta/{registration}/bukti', [AdminRegistrationController::class, 'proof'])->name('registrations.proof');

        Route::get('/event/{event}/bagan', [AdminBracketController::class, 'index'])->name('brackets.index');
        Route::post('/event/{event}/bagan/buat', [AdminBracketController::class, 'generate'])->name('brackets.generate');
        Route::patch('/event/{event}/bagan/{match}', [AdminBracketController::class, 'updateMatch'])->name('brackets.update-match');

        Route::get('/event/{event}/pengumuman', [AdminAnnouncementController::class, 'index'])->name('announcements.index');
        Route::post('/event/{event}/pengumuman', [AdminAnnouncementController::class, 'store'])->name('announcements.store');
        Route::delete('/event/{event}/pengumuman/{announcement}', [AdminAnnouncementController::class, 'destroy'])->name('announcements.destroy');

        Route::get('/pengaturan', [AdminSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/pengaturan', [AdminSettingController::class, 'update'])->name('settings.update');
    });

require __DIR__.'/auth.php';
