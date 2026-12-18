<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SommeController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/somme/{x}/{y}', [SommeController::class, 'calculer']);