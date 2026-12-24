<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ms/zh', function () {
    return view('home', [ 'name' => 'musab']);
});
