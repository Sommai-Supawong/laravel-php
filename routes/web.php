<?php

use Illuminate\Support\Facades\Route;
use App\HTTP\Controllers\PublicController;

Route::get('/', [PublicController::class,'index']);
