<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return 'Hello Laravel dari nim 1234567890';
});

Route::get('/profil', function () {
    return view('pages.profil');
});

Route::get('/home', function () {
    return ('Selamat Pagi Dunia,707082400145');
});