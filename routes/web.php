<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return '<h1>Hello Laravel!</h1>' .
           '<h2>My name is Ronnaphat Nawiset</h2>'.
           '<h2>My student ID is 68160118</h2>'.
           '<p>test</p>';
});
