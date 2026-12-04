<?php

use App\Http\Controllers\Admin\AdminExportController;
use App\Http\Controllers\Admin\AdminGalleryController;
use App\Http\Controllers\Admin\AdminMatchController;    
use App\Http\Controllers\Admin\AdminPlayerController;
use App\Http\Controllers\Admin\AdminStatisticController;
use App\Http\Controllers\Admin\AdminTeamController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlayerProfileController;
use App\Http\Controllers\PlayerNotificationController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\StatisticController;
use App\Http\Controllers\TeamPlayerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - WIKCUP (Wikrama Cup Basketball)
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. PUBLIC ROUTES
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/jadwal', [ScheduleController::class, 'index'])->name('schedule.index');
Route::get('/hasil', [ResultController::class, 'index'])->name('result.index');
Route::get('/hasil/{id}', [ResultController::class, 'show'])->name('result.show');
Route::get('/tim', [TeamPlayerController::class, 'index'])->name('team.index');
Route::get('/tim/{id}', [TeamPlayerController::class, 'showTeam'])->name('team.show');
Route::get('/pemain/{id}', [TeamPlayerController::class, 'showPlayer'])->name('player.show');
Route::get('/statistik', [StatisticController::class, 'index'])->name('statistic.index');
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/pemain/{id}/qr', [QrCodeController::class, 'generateSvg'])->name('player.qr');
Route::get('/pemain/{id}/qr/download', [QrCodeController::class, 'download'])->name('player.qr.download');

// ==========================================
// 2. AUTHENTICATION ROUTES
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ==========================================
// 3. PEMAIN (PLAYER) PROTECTED ROUTES
// ==========================================
Route::middleware('auth')->group(function () {
    Route::get('/ganti-password', [AuthController::class, 'showRequiredPasswordChange'])->name('player.password.change');
    Route::put('/ganti-password', [AuthController::class, 'updateRequiredPassword'])->name('player.password.update');
});

Route::middleware('auth')->group(function () {
    Route::middleware('password.change.required')->group(function () {
        Route::get('/profil', [PlayerProfileController::class, 'show'])->name('player.profile');
        Route::put('/profil', [PlayerProfileController::class, 'update'])->name('player.profile.update');
        Route::get('/profil/qr', [QrCodeController::class, 'generateMine'])->name('player.profile.qr');
        Route::get('/profil/qr/download', [QrCodeController::class, 'downloadMine'])->name('player.profile.qr.download');
        Route::post('/notifikasi/{notificationId}/baca', [PlayerNotificationController::class, 'markRead'])->name('player.notifications.read');
        Route::post('/notifikasi/baca-semua', [PlayerNotificationController::class, 'markAllRead'])->name('player.notifications.read-all');
        Route::get('/notifikasi', [PlayerNotificationController::class, 'index'])->name('player.notifications.index');
        Route::get('/notifikasi/{notificationId}/buka', [PlayerNotificationController::class, 'open'])->name('player.notifications.open');
    });
});

// ==========================================
// 4. ADMIN DASHBOARD & CRUD ROUTES
// ==========================================
Route::prefix('admin')->as('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('players', [AdminPlayerController::class, 'index'])->name('players.index');
    Route::post('players/{id}/reset-password', [AdminPlayerController::class, 'resetPassword'])->name('players.reset-password');

    // Export Excel routes (MUST be before resource routes to avoid wildcard conflicts)
    Route::get('teams/export-excel', [AdminExportController::class, 'exportTeams'])->name('teams.export.excel');
    Route::get('matches/export-excel', [AdminExportController::class, 'exportMatches'])->name('matches.export.excel');
    Route::get('statistics/export-excel', [AdminExportController::class, 'exportStatistics'])->name('statistics.export.excel');

    Route::resource('teams', AdminTeamController::class);
    
    // Redirect old match stats route to admin.statistics.index
    Route::get('matches/{match}/stats', function ($match) {
        return redirect()->route('admin.statistics.index', ['match_id' => $match]);
    })->name('matches.stats.edit');
    
    Route::resource('matches', AdminMatchController::class);
    
    // Dedicated Box Score & Statistics routes
    Route::get('statistics', [AdminStatisticController::class, 'index'])->name('statistics.index');
    Route::put('statistics/batch/{match}', [AdminStatisticController::class, 'updateBatch'])->name('statistics.batch.update');
    Route::post('statistics/player', [AdminStatisticController::class, 'storePlayer'])->name('statistics.player.store');
    Route::put('statistics/player/{id}', [AdminStatisticController::class, 'updatePlayer'])->name('statistics.player.update');
    Route::post('statistics/team', [AdminStatisticController::class, 'storeTeam'])->name('statistics.team.store');
    Route::delete('statistics/{id}', [AdminStatisticController::class, 'destroy'])->name('statistics.destroy');
    Route::delete('statistics/match/{match}/clear', [AdminStatisticController::class, 'clearMatchStats'])->name('statistics.match.clear');
    
    Route::resource('galleries', AdminGalleryController::class);
});
