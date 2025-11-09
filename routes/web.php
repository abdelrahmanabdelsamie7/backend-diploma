<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;
// localhost:8000/uri

Route::get('', function () {
    return view("welcome");
})->name('home');

Route::prefix('categories')->name('categories')->group(function () {
    Route::get('/', [CategoryController::class, 'index'])->name('.index');
    Route::get('/create', [CategoryController::class, 'create'])->name('.create');
    Route::post('/store', [CategoryController::class, 'store'])->name('.store');
    Route::get('/{id}', [CategoryController::class, 'show'])->name('.show');
    Route::get('hamada/{id}', [CategoryController::class, 'edit'])->name('.edit');
    Route::put('update/{id}', [CategoryController::class, 'update'])->name('.update');
    Route::delete('delete/{id}', [CategoryController::class, 'destroy'])->name('.delete');
});