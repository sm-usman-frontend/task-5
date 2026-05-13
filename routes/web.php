<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;


Route::get('/', [StudentController::class, 'index']);
Route::get('/student-report/{id}', [StudentController::class, 'report'])->name('student.report');
Route::post('/add-student', [StudentController::class, 'store'])->name('student.store');
Route::get('/student/{id}/edit', [StudentController::class, 'edit'])->name('student.edit');
Route::put('/student/{id}', [StudentController::class, 'update'])->name('student.update');
Route::delete('/student/{id}', [StudentController::class, 'destroy'])->name('student.delete');

use App\Http\Controllers\UserController;
Route::resource('users', UserController::class);