<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/form1', 'form1')->name('form1');

Route::view('/form2', 'form2')->name('form2');
