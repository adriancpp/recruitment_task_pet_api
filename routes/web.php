<?php

use App\Http\Controllers\PetController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('pets.index'));

Route::resource('pets', PetController::class);
Route::post('pets/{pet}/photos', [PetController::class, 'storePhoto'])->name('pets.photos.store');
Route::delete('pets/{pet}/photos', [PetController::class, 'destroyPhoto'])->name('pets.photos.destroy');
