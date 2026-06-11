<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function (){
    return 'Hello World';
});

Route::get('/about', function (){
    return view('about');
});

Route::get('/contact', function (){
    return view('contact');
})->name('contact');

Route::get('/student/{id}', function ($id){
    return 'Student ID:- '. $id;
});

Route::get('/profile/{name}', function ($name = 'Default Name') {
    return 'Name:- '. $name;
});
