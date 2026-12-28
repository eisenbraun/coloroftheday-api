<?php

use App\Http\Controllers\ColorController;
use Illuminate\Support\Facades\Route;

// Version 1 is served from both /api and /api/v1
Route::get('/', [ColorController::class, 'index']);
Route::get('/v1', [ColorController::class, 'index']);
