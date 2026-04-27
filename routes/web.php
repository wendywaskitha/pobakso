<?php

use App\Http\Controllers\KasirController;
use App\Http\Controllers\DineInController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Route::get('/', function () {
//     return view('welcome');
// });

// Logout route
Route::post('/pos/logout', function () {
    Auth::logout();
    return redirect()->route('filament.admin.auth.login');
})->name('pos.logout');

Route::middleware(['auth.pos'])->group(function () {
    // Kasir routes - accessible by admin and kasir
    Route::middleware(['role:admin,kasir'])->group(function () {
        // Mode selector (landing page)
        Route::get('/kasir', function () {
            return view('kasir.mode-selector');
        })->name('kasir.mode');
        
        // Take Away (existing POS)
        Route::get('/kasir/take-away', [KasirController::class, 'index'])->name('kasir.index');
        Route::post('/kasir/checkout', [KasirController::class, 'store'])->name('kasir.checkout');
        Route::get('/kasir/receipt/{id}', [KasirController::class, 'receipt'])->name('kasir.receipt');

        // Dine-In routes
        Route::get('/kasir/dine-in', [DineInController::class, 'index'])->name('kasir.dine-in.tables');
        Route::get('/kasir/dine-in/{table}', [DineInController::class, 'show'])->name('kasir.dine-in.show');
        Route::post('/kasir/dine-in/{table}/order', [DineInController::class, 'store'])->name('kasir.dine-in.store');
        Route::get('/kasir/dine-in/{table}/payment', [DineInController::class, 'payment'])->name('kasir.dine-in.payment');
        Route::post('/kasir/dine-in/{table}/process-payment', [DineInController::class, 'processPayment'])->name('kasir.dine-in.process-payment');
        Route::get('/kasir/dine-in/receipt/{order}', [DineInController::class, 'receipt'])->name('kasir.dine-in.receipt');
        Route::delete('/kasir/dine-in/item/{item}/remove', [DineInController::class, 'removeItem'])->name('kasir.dine-in.remove-item');
        Route::post('/kasir/dine-in/item/{item}/served', [DineInController::class, 'markServed'])->name('kasir.dine-in.mark-served');
    });

    // Reports - accessible by admin only
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/reports/daily', [ReportController::class, 'daily'])->name('reports.daily');
        Route::get('/reports/monthly', [ReportController::class, 'monthly'])->name('reports.monthly');
        Route::get('/reports/profit-loss', [ReportController::class, 'profitLoss'])->name('reports.profit-loss');
        
        // Printer Test
        Route::get('/printer/test/{printer}', [KasirController::class, 'testPrinter'])->name('printer.test');
    });
});
