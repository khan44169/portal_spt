<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Dashboard');
});
Route::get('/home', function () {
    return view('home');
});
Route::get('/registration', function () {
    return view('registration');
});
Route::get('/users', function () {
    return view('users');
});
Route::get('/letter',function(){
    return view('addnewletter');
});
Route::get('/letters', function () {
    return view('letters');
});
Route::get('leads',function(){
    return view('leads');
});
Route::get('/leads-dashboard', function () {
    return view('leads-dashboard');
});

