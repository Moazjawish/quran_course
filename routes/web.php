<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/welcome', function () {
    echo("Welcome page.");
});

Route::get('{any}', function () {
    return view('app');
})->where('any', '^(?!storage).*$');
