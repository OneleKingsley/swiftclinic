<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\SpecialtyController;

Route::get('/', [PageController::class, 'display_homepage'])->name('home');
Route::get('/contact', [PageController::class, 'display_contactpage'])->name('contact');


Route::resource('doctors', DoctorController::class);
Route::resource('specialties', SpecialtyController::class);


