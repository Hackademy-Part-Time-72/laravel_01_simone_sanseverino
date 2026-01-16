<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Homepage');
});

Route::get('Page1', function () {
    return view('Page1');
});

Route::get('Page2', function () {
    return view('Page2');
});
