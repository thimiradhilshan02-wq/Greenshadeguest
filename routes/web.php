<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});
Route::get('/attractions/pattipola-station', function () {
    return view('attractions.pattipola-station');
});

Route::get('/attractions/ambewela-farm', function () {
    return view('attractions.ambewela-farm');
});

Route::get('/attractions/milco-factory', function () {
    return view('attractions.milco-factory');
});