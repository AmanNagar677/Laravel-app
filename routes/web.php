<?php

use Illuminate\Support\Facades\Route;
// to make controller class
//php artisan make:controller UserController 

use App\Http\Controllers\UserController;
//to call controller 
Route::get('getuser',[UserController::class,'user']);
Route::get('getuser/{name}',[UserController::class,'getusername']);
Route::get('/', function () {
    return view('welcome');
});
Route::get('/about/{name}', function ($name) {
    return view('about',['name'=>$name]);
});
// Route::get('/home', function () {
//     return view('home');
// });