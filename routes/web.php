<?php

use Illuminate\Support\Facades\Route;

Route::get('/anket', function () {
    return view('anket');
});
Route::post('/anket', [App\Http\Controllers\AnketController::class, 'kaydet'])->name('anket.kaydet');
