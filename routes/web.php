<?php
   
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ColorController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AnalyticsController::class, 'dashboard'])->name('dashboard');
    Route::get('/transactions', [AnalyticsController::class, 'transactions'])->name('transactions.index');
    Route::post('/transactions', [AnalyticsController::class, 'storeTransaction'])->name('transactions.store');
    Route::delete('/transactions/{transaction}', [AnalyticsController::class, 'deleteTransaction'])->name('transactions.destroy');
    Route::get('/recommendations', [AnalyticsController::class, 'recommendations'])->name('recommendations.index');
    Route::get('/forecasts', [AnalyticsController::class, 'forecast'])->name('forecasts.index');
    Route::get('/assistant', [AnalyticsController::class, 'assistant'])->name('assistant.index');
    Route::post('/assistant', [AnalyticsController::class, 'assistant'])->name('assistant.ask');
});

Route::middleware(['auth', 'owner'])->group(function () {
    Route::get('/logs', [LogController::class, 'index'])->name('logs.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{option}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{option}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::post('/colors', [ColorController::class, 'store'])->name('colors.store');
    Route::put('/colors/{option}', [ColorController::class, 'update'])->name('colors.update');
    Route::delete('/colors/{option}', [ColorController::class, 'destroy'])->name('colors.destroy');
});

require __DIR__.'/auth.php';
