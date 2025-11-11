<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/home',function () {
    return view ('home');
});

Route::get('/about',function () {
    return view ('about');
});

Route::get('/profile', [StudentController::class, 'create'])->name('students.create');
Route::post('/profile', [StudentController::class, 'store'])->name('students.store');
Route::get('/table', [StudentController::class, 'index'])->name('students.index');