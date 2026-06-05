<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::view('/', 'welcome');
Route::view('/user/home', 'user.home');
Route::view('/user/dashboard', 'user.dashboard');
Route::view('/user/transfer', 'user.transfer');
Route::view('/user/transactions', 'user.transactions');
Route::view('/user/rates-crypto', 'user.rates-crypto');


Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login']);
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
Route::get('/admin/transactions', [AdminController::class, 'transactions'])->name('admin.transactions');
Route::get('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

Route::view('/auth/login', 'auth.login')->name('auth.login');
Route::view('/auth/register', 'auth.register');