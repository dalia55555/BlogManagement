<?php

use App\Http\Controllers\LangController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\TelrController;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Broadcasting routes for authenticated channels
Broadcast::routes(['middleware' => ['web', 'auth:admin']]);
Route::post('/broadcasting/auth', function () {
    // Only authenticate if user is logged in as admin
    if (auth()->guard('admin')->check()) {
        return response()->json(['auth' => true]);
    }

    return response()->json(['auth' => false], 403);
})->middleware(['web', 'auth:admin'])->name('broadcasting.auth');


Route::get('/change-language/{lang}', [LangController::class, 'changeLang'])->name('change-language');
// Route::delete('media-delete/{id}', [MediaController::class, 'destroy'])->name('media.destroy');
