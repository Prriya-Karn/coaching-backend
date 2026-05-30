<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentsController;

Route::get('/', function () {
    return view('welcome');
});


// Route::get('/home', function () {
//     return view('home');
// });
 


// Route::redirect('/','/home');



Route::get('/about/{name}',function($name){ 
    return view('about',['myName'=>$name]);
});



// Route method :-
Route::view('/home','home');



Route::get('user/{name}', [UserController::class, 'getUser']);

Route::get('login',[UserController::class,'adminLogin']);

Route::get('users/{id}',[UserController::class,'adminUser']);

Route::get('data/{name}',[UserController::class,'superAdminData']);

Route::get('stuname/{name}',[UserController::class,'superAdminStuName']);

Route::get('/students',[StudentsController::class,'getStudentData']);






