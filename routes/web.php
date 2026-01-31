<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('/Home/index');
});
Route::get('/facilities', function () {
    return view('Home.fasilitas');
})->name('facilities');
Route::get('/login', function () {
    return view('auth.login');
})->name('login');
Route::view('/user/dashboard', 'user.dashboard');
Route::view('/admin/dashboard', 'admin.dashboard');
