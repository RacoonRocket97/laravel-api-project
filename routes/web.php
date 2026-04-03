<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('home');
});

Route::get('/stats', function () {
    return view('stats');
});

Route::get('/register', function () {
    return view('register');
});

Route::get('/login', function () {
    return view('login', ['message' => '', 'message_type' => '']);
});

Route::post('/login', function (Request $request) {
    $message = '';
    $message_type = '';

    if ($request->input('login') === 'admin' && $request->input('password') === 'sting123') {
        $message = 'Authorization passed successfully!';
        $message_type = 'success';
    } else {
        $message = 'Invalid login or password.';
        $message_type = 'error';
    }

    return view('login', ['message' => $message, 'message_type' => $message_type]);
});
