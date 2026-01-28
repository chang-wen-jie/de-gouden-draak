<?php

use App\Http\Controllers\CashDeskController;
use App\Http\Controllers\DailySalesReportController;
use App\Http\Controllers\HelpRequestController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\TakeawayController;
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

    Route::get('/takeaway', [TakeawayController::class, 'index'])->name('takeaway');
    Route::post('/takeaway', [TakeawayController::class, 'store'])->name('takeaway.store');
    Route::get('/takeaway/thanks/{order}', [TakeawayController::class, 'success'])->name('takeaway.success');
});


Route::middleware(['auth'])->prefix('app')->group(function () {

    Route::get('/kassa', [CashDeskController::class, 'index'])->name('cashdesk.index');
    Route::post('/kassa/pay', [CashDeskController::class, 'store'])->name('cashdesk.store');

    Route::get('/help-requests', function () {
        return Inertia::render('app/HelpRequests');
    })->name('app.help-requests');

    Route::middleware('admin')->group(function () {
        Route::get('/sales', [SalesController::class, 'index'])->name('sales.index');
        Route::resource('/menu', MenuController::class)->names('app.menu');

        Route::get('/reports', [DailySalesReportController::class, 'index'])->name('daily-sales-reports.index');
        Route::get('/reports/{report}/download', [DailySalesReportController::class, 'download'])->name('daily-sales-reports.download');
    });
});

Route::middleware(['auth'])->group(function () {
    Route::post('/help/request', [HelpRequestController::class, 'store']);
    Route::post('/help/cancel', [HelpRequestController::class, 'cancel']);
    Route::get('/help/open-requests', [HelpRequestController::class, 'index']);
    Route::post('/help/resolve/{helpRequest}', [HelpRequestController::class, 'resolve']);
});


Route::post('/logout', function (Request $request) {
    Auth::guard('web')->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
})->name('logout');

require __DIR__.'/settings.php';
