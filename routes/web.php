<?php

use App\Http\Controllers\AssocieController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CreationSocieteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('clients',ClientController::class);
Route::resource('associes',AssocieController::class);
Route::resource('creation_societes',CreationSocieteController::class);
