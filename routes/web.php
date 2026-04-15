<?php
use Illuminate\Support\Facades\Route;

Route::get('/', 'MenuController@home');
Route::get('/photos', 'MenuController@photos');
Route::get('/contact', 'MenuController@contact');