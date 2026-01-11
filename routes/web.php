<?php

use App\Http\Controllers\CashDeskController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\SalesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::name('website.')->group(function () {
    Route::get('/', function () {
        return Inertia::render('website/Welcome', [
            'canRegister' => Features::enabled(Features::registration()),
        ]);
    })->name('welcome');

    Route::get('/contact', function () {
        return Inertia::render('website/Contact');
    })->name('contact');

    Route::get('/news', function () {
        return Inertia::render('website/News');
    })->name('news');

    Route::get('/menu', function () {
        return Inertia::render('website/Menu');
    })->name('menu');
});


Route::middleware(['auth'])->prefix('app')->group(function () {

    Route::get('/kassa', [CashDeskController::class, 'index'])->name('cashdesk.index');
    Route::post('/kassa/pay', [CashDeskController::class, 'store'])->name('cashdesk.store');

    Route::get('/sales', [SalesController::class, 'index'])->name('sales.index');

    Route::resource('/menu', MenuController::class)
        ->names('app.menu');
});

Route::post('/logout', function (Request $request) {
    Auth::guard('web')->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
})->name('logout');

require __DIR__.'/settings.php';
