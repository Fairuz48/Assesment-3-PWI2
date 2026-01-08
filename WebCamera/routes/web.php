<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\AccountController;

/* DEFAULT */
Route::get('/', fn () => redirect()->route('login'));

/* AUTH UI */
Route::get('/login', fn () => view('pages.login'))->name('login');
Route::get('/register', fn () => view('pages.register'))->name('register');

/* AUTH ACTION */
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/camera', fn () => view('pages.camera'))->name('camera');
Route::get('/account', fn () => view('pages.account'))->name('account');

Route::get('/gallery', [PhotoController::class, 'gallery'])->name('gallery');
Route::post('/camera', [PhotoController::class, 'store'])->name('photos.store');
Route::delete('/account/delete', [AccountController::class, 'destroy'])->name('account.delete');


Route::resource('photos', PhotoController::class);
Route::get('/photos/{id}/edit', [PhotoController::class, 'edit'])->name('photos.edit');
Route::post('/photos/{id}', [PhotoController::class, 'update'])->name('photos.update');

Route::get('/about', fn () => view('pages.about'))->name('about');
Route::get('/forgot-password', fn () => view('pages.forgot-password'))->name('forgot.password');