<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// add about page
Route::get('/about', [App\Http\Controllers\PagesController::class, 'index'])->name('about');

// add contact page
Route::get('/contact', [App\Http\Controllers\ContactController::class, 'index'])->name('contact');
