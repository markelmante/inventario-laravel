<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
Route::get('/', function () {
    return redirect()->route('categories.index');
});


Route::resource('categories', CategoriaController::class);


Route::resource('products', ProductoController::class);
Route::get('inventory', [InventarioController::class, 'index'])->name('inventory.index');


Route::get('user/{userId}/profile', [ProfileController::class, 'show'])->name('user.profile.show');

Route::resource('suppliers', SupplierController::class);