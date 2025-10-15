<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::get('/', [App\Http\Controllers\PortafolioController::class, 'index']);
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/storage/private/{filename}', function ($filename) {
    $path = storage_path('app/private/' . $filename);

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->file($path); // O response()->download($path)
});

// Route::get('/portafolio', [App\Http\Controllers\PortafolioController::class, 'index'])->name('portafolio.index');
