<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('homescreen');
});

Route::get('/combate', function () {
    return view('combat');
})->name('Combate');

Route::get('/credits', function () {
    return view('credits');
})->name('creditos');