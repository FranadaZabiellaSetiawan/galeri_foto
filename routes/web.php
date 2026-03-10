<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/foto/store', [HomeController::class, 'store'])->name('foto.store');
Route::post('/album/store', [HomeController::class, 'storeAlbum'])->name('album.store');

Route::middleware([
    'auth',
])->group(function () {
    Route::get('/foto/{id}', [HomeController::class, 'show'])->name('foto.show');
    Route::post('/foto/{id}/like', [HomeController::class, 'like'])->name('foto.like');
    Route::post('/foto/{id}/comment', [HomeController::class, 'comment'])->name('foto.comment');
    Route::delete('/comment/{id}', [HomeController::class, 'deleteComment'])->name('comment.delete');
    Route::delete('/foto/{id}', [HomeController::class, 'destroy'])->name('foto.destroy');
});
