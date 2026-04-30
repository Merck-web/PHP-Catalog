<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home']);
Route::get('/product/{product}', [PageController::class, 'productShow']);

Route::get('/login', [PageController::class, 'login'])->name('login');
Route::post('/login', [PageController::class, 'loginPost']);
Route::post('/logout', [PageController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/products', [PageController::class, 'adminProducts']);
    Route::get('/products/create', [PageController::class, 'adminProductCreate']);
    Route::post('/products', [PageController::class, 'adminProductStore']);
    Route::get('/products/{product}/edit', [PageController::class, 'adminProductEdit']);
    Route::put('/products/{product}', [PageController::class, 'adminProductUpdate']);
    Route::delete('/products/{product}', [PageController::class, 'adminProductDestroy']);
});
