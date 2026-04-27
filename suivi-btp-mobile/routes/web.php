<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('chantiers.index'));

Route::get('/pointage', fn() => view('pointage.index'));

Route::get('/materiaux', fn() => view('materiaux.index'));

Route::get('/sync', fn() => view('sync.index'));

Route::get('/login', fn() => view('auth.login'));
