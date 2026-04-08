<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

<<<<<<< HEAD
Route::get('/', function () {
    return view('pages.landing');
});
=======
// UBAH BAGIAN INI: Tambahkan nama route agar bisa dipanggil di navbar
Route::get('/', function () {
    return view('pages.landing');
})->name('pages.landing');
>>>>>>> 23deba2907c6c61ed492ed2c5f7695c52e8efdb4

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

<<<<<<< HEAD
require __DIR__.'/auth.php';
=======
require __DIR__.'/auth.php';
>>>>>>> 23deba2907c6c61ed492ed2c5f7695c52e8efdb4
