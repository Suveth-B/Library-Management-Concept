<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/student',function(){
    return view('student');
});

Route::get('/book',function(){
    return view('book');
});

Route::get('/issue',function(){
    return view('issue');
});


Route::post('/addbook',[UserController::class,'addbook']);

Route::post('/addstudent',[UserController::class,'addstudent']);

Route::post('/issuebook',[UserController::class,'issuebook']);

Route::get('/search',[UserController::class,'search']);

Route::get('/return',[UserController::class,'view']);

Route::get('/returnbook/{id}',[UserController::class,'returnbook']);


