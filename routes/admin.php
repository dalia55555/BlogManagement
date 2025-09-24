<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Broadcast;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\SosOrderController;
use App\Http\Controllers\Admin\FamousPlaceController;
use App\Http\Controllers\Admin\BreakdownLogController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\SmsProviderController;
use App\Http\Controllers\Admin\TempUploadController;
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
    ]);
});

