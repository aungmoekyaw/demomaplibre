<?php

use App\Http\Controllers\BusinessDetailController;
use Illuminate\Support\Facades\Route;



Route::middleware(['auth', 'verified'])->group(function () {
    
     Route::get('/dashboard', [App\Http\Controllers\BusinessDetailController::class, 'index'])->name('dashboard');
     Route::post('/business-details', [App\Http\Controllers\BusinessDetailController::class, 'store'])->name('business-details.store'); 
     Route::get('/',[BusinessDetailController::class,'indexmaplibre'])->name('indexmaplibre');
});



require __DIR__.'/settings.php';
