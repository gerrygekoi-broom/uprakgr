<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return redirect()->route('menus.index');
});

Route::resource('menus', MenuController::class);
Route::resource('orders', OrderController::class);
Route::get('orders/{id}/receipt', [OrderController::class, 'receipt'])->name('orders.receipt');

Route::get('/test-menus', function () {
    $menus = \App\Models\Menu::all();
    return response()->json($menus);
});
