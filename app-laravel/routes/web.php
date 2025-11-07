<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AmhsController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/amhs', [AmhsController::class, 'index'])->name('amhs.index');
