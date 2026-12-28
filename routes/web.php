<?php

use Illuminate\Support\Facades\Route;

// The API remains protected by JWT middleware. The frontend verifies roles via /auth/me.
Route::view('/', 'flipplay', ['page' => 'catalog'])->name('home');
Route::view('/login', 'flipplay', ['page' => 'login'])->name('login');
Route::view('/register', 'flipplay', ['page' => 'register'])->name('register');
Route::view('/creator-studio', 'flipplay', ['page' => 'studio'])->name('studio');

Route::view('/my-ratings', 'flipplay', ['page' => 'ratings'])->name('ratings');
