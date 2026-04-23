<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\CalendarController;

Route::get('/view-voeux', function () { return view('calendar.voeux'); });
Route::get('/view-formations', function () { return view('calendar.formations'); });
Route::get('/go/{slug}', [CalendarController::class, 'redirect'])->name('go');
Route::get('/menu/{id}', [MenuItemController::class, 'show'])->name('menu.show');

Route::middleware(['auth'])->group(function () {
    Route::get('/', fn() => redirect('/dashboard'));
    Route::get('/dashboard', [QrCodeController::class, 'index'])->name('dashboard');
    Route::post('/qrcodes', [QrCodeController::class, 'store'])->name('qrcodes.store');
    Route::put('/qrcodes/{id}', [QrCodeController::class, 'update'])->name('qrcodes.update');
    Route::delete('/qrcodes/{id}', [QrCodeController::class, 'destroy'])->name('qrcodes.destroy');
    Route::get('/qrcodes/{id}/stats', [QrCodeController::class, 'stats'])->name('qrcodes.stats');
    Route::post('/qrcodes/{id}/schedule', [QrCodeController::class, 'schedule'])->name('qrcodes.schedule');
    Route::get('/menu/{qr_code_id}', [MenuItemController::class, 'dashboard'])->name('menu.index');
    Route::post('/menu/{qr_code_id}', [MenuItemController::class, 'store'])->name('menu.store');
    Route::put('/menu/item/{id}', [MenuItemController::class, 'update'])->name('menu.update');
    Route::delete('/menu/item/{id}', [MenuItemController::class, 'destroy'])->name('menu.destroy');
    Route::post('/menu/item/{id}/toggle', [MenuItemController::class, 'toggleAvailability'])->name('menu.toggle');
});

require __DIR__.'/auth.php';

Route::get('/vcard/{slug}', [App\Http\Controllers\VcardController::class, 'show'])->name('vcard.show');

Route::get('/vcard/{slug}', [App\Http\Controllers\VcardController::class, 'show'])->name('vcard.show');

Route::post('/vcard/{qr_code_id}/update', [App\Http\Controllers\VcardController::class, 'update'])->name('vcard.update')->middleware('auth');
