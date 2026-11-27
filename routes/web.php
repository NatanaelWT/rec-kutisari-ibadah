<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Settings\SettingsController;
use App\Http\Controllers\Worship\ServiceScheduleController;
use App\Http\Controllers\Worship\ServiceScheduleImageController;
use App\Http\Middleware\WrapUnsafeRequestInTransaction;
use Illuminate\Support\Facades\Route;

Route::get('/', static function () {
    return is_logged_in()
        ? redirect()->route('worship.penatalayan')
        : redirect()->route('auth.login');
})->name('home');

Route::get('/login', [LoginController::class, 'show'])->name('auth.login');
Route::post('/login', [LoginController::class, 'store'])->name('auth.login.store');
Route::post('/logout', [LogoutController::class, 'destroy'])
    ->middleware('rec.auth')
    ->withoutMiddleware(WrapUnsafeRequestInTransaction::class)
    ->name('auth.logout');

Route::middleware('rec.auth')->group(function (): void {
    Route::get('/pengaturan', [SettingsController::class, 'index'])->name('settings');
    Route::post('/pengaturan', [SettingsController::class, 'update'])->name('settings.update');

    Route::prefix('ibadah')->name('worship.')->group(function (): void {
        Route::get('/penatalayan', [ServiceScheduleController::class, 'index'])->name('penatalayan');
        Route::post('/penatalayan', [ServiceScheduleController::class, 'store'])->name('penatalayan.store');
        Route::get('/penatalayan/gambar', [ServiceScheduleImageController::class, 'download'])->name('penatalayan.image');
        Route::delete('/penatalayan/{month}', [ServiceScheduleController::class, 'destroy'])
            ->where('month', '[0-9]{4}-[0-9]{2}')
            ->name('penatalayan.destroy');
    });
});
