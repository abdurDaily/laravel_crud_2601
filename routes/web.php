<?php

use App\Http\Controllers\student\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/register', [StudentController::class, 'index'])->name('std.index');
Route::post('/register', [StudentController::class, 'store'])->name('std.store');