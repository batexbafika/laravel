<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MathsController;

Route::get('/calculate', [mathsController::class, 'index']);
Route::post('/calculate', [mathsController::class, 'calculater'])->name('calculate.calculating');



