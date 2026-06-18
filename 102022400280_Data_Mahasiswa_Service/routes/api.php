<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/v1/students', [StudentController::class, 'index']);

Route::post('/v1/students/validate-quota', [StudentController::class, 'validateQuota']);

Route::get('/v1/students/{id}', [StudentController::class, 'show']);