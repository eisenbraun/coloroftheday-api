<?php

use App\Http\Controllers\ColorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [ColorController::class, 'index']);
