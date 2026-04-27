<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('chantiers.index');
});

Route::get('/pointage', function () {
    return view('pointage.index');
});

Route::get('/materiaux', function () {
    return view('materiaux.index');
});

Route::get('/sync', function () {
    return view('sync.index');
});

Route::get('/login', function () {
    return view('auth.login');
});
