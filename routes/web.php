<?php

/**
 * @project     Tutorial 05 - PHP | Telkom University
 * @author      Muhammad Farid (1304221029)
 * @created     2026-03-09
 * @copyright   (c) 2026 Farid. All rights reserved.
 */

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/lat1', 'App\Http\Controllers\Lat1Controller@index');

Route::get('/lat1/m2', 'App\Http\Controllers\Lat1Controller@method2');