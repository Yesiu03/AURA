<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AIController;

Route::get('/', [AIController::class, 'index']);
Route::post('/analyze', [AIController::class, 'analyze']);