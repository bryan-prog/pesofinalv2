<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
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

Route::get('/', fn() => view('auth.login'));
Route::view('/apply', 'apply')->name('public.apply');
Auth::routes();

Route::group(['middleware' => 'prevent-back-history'], function () {

    Route::get('Homepage', [HomeController::class, 'homepage'])->name('Homepage');

    Route::get('/client', [ApplicationController::class, 'create'])->name('applications.create');
    Route::post('/client', [ApplicationController::class, 'store'])->name('applications.store');
});
