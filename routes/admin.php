<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['middleware' => ['guest:admin', 'localization']], function () {
    Route::get('login', [LoginController::class, 'create'])
        ->name('login');
    Route::post('login', [LoginController::class, 'store']);
});

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::group(['middleware' => ['auth:admin', 'localization']], function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');
    Route::resources([
        'admins' => AdminController::class,
        'posts' => PostController::class,
    ]);

    Route::patch('posts/{post}/change-status', [PostController::class, 'changeStatus'])
    ->name('posts.changeStatus');
});

