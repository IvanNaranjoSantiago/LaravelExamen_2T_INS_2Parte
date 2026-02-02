<?php

use App\Http\Controllers\BlogINSController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/blog');

Route::resource('blog', BlogINSController::class)
    ->only(['index', 'show']);
