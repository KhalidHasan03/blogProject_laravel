<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\profileController;


use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/',[HomeController::class,'homepage']);


Route::get('/home', [HomeController::class, 'index'])->middleware('auth')->name('home');

// Admin route
Route::get('/admin', function () {

    return view('admin.adminhome');
})->name('admin.index');

// Count all users and show on admin dashboard
Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');


// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [profileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [profileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [profileController::class, 'destroy'])->name('profile.destroy');
});



// Registration and Login routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register.show');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login.show');
Route::post('/login', [AuthController::class, 'login'])->name('login');


// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware('auth')->name('dashboard');


// Logout route
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');




Route::get('/post_page',[AdminController::class,'post_page']);

Route::post('/add_post',[AdminController::class,'add_post']);

Route::get('/show_post',[AdminController::class,'show_post']);


Route::get('/delete_post/{id}',[AdminController::class,'delete_post']);

Route::get('/edit_post/{id}',[AdminController::class,'edit_post']);

Route::post('/update_post/{id}',[AdminController::class,'update_post']);


Route::get('/post_details/{id}',[HomeController::class,'post_details']);

// user create post
Route::get('/create_post',[HomeController::class,'create_post'])->middleware('auth');

Route::post('/user_post',[HomeController::class,'user_post'])->middleware('auth');


Route::get('/my_post',[HomeController::class,'my_post'])->middleware('auth');

Route::get('/user-posts/{userId}', [HomeController::class, 'userPosts'])->middleware('auth');


Route::get('/my_post_delete/{id}', [HomeController::class, 'my_post_delete'])->middleware('auth');


// Show the update form (GET method)
Route::get('/post_update_data/{id}', [HomeController::class, 'post_update_data'])->middleware('auth')->name('post_update_data');

// Handle the update submission (POST method)
Route::post('/post_update_data/{id}', [HomeController::class, 'update_post'])->middleware('auth');


// Accept post by admin
Route::get('/accept_post/{id}',[AdminController::class,'accept_post']);

Route::get('/reject_post/{id}',[AdminController::class,'reject_post']);







