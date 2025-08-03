<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\WalletController;
use App\Models\Winner;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Public routes
Route::get('/', function () {
    $recentWinners = Winner::with(['user', 'game'])
        ->recent(7)
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();
    
    return view('welcome', compact('recentWinners'));
})->name('welcome');

Route::get('/winners', [GameController::class, 'winners'])->name('public.winners');
Route::get('/how-to-play', [GameController::class, 'howToPlay'])->name('public.how-to-play');

// Authentication routes
Auth::routes(['verify' => true]);

// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    
    // Game routes
    Route::prefix('games')->name('games.')->group(function () {
        Route::get('/', [GameController::class, 'index'])->name('index');
        Route::get('/stake', [GameController::class, 'stake'])->name('stake');
        Route::post('/stake', [GameController::class, 'placeStake'])->name('place-stake');
        Route::get('/status', [GameController::class, 'getGameStatus'])->name('status');
        Route::get('/history', [GameController::class, 'history'])->name('history');
        Route::get('/winners', [GameController::class, 'winners'])->name('winners');
        
        // Admin only
        Route::post('/trigger-spin/{game}', [GameController::class, 'triggerSpin'])
            ->name('trigger-spin')
            ->middleware('admin');
    });
    
    // Wallet routes
    Route::prefix('wallet')->name('wallet.')->group(function () {
        Route::get('/', [WalletController::class, 'index'])->name('index');
        Route::get('/deposit', [WalletController::class, 'deposit'])->name('deposit');
        Route::post('/deposit', [WalletController::class, 'processDeposit'])->name('process-deposit');
        Route::get('/withdraw', [WalletController::class, 'withdraw'])->name('withdraw');
        Route::post('/withdraw', [WalletController::class, 'processWithdrawal'])->name('process-withdrawal');
        Route::get('/transactions', [WalletController::class, 'transactions'])->name('transactions');
        Route::get('/balance', [WalletController::class, 'getBalance'])->name('balance');
    });
});

// Admin middleware (we'll create this)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Admin routes will be added later
});
