<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/solid', function () {
    return view('solid');
});

Route::get('/acoplamiento-cohesion', function () {
    return view('acoplamiento-cohesion');
});

Route::get('/inyeccion-dependencia', function () {
    return view('inyeccion-dependencia');
});