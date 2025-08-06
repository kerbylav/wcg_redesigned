<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/offline.html', function () {
    return response()->file(public_path('offline.html'));
});
