<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register']); 

Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'prevent-back-history'])->group(function () {
    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
});

Route::middleware(['auth', 'role:admin', 'prevent-back-history'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::resource('posts', PostController::class)->except('index'); 

    Route::get('/user', [UserController::class, 'index'])->name('posts.users');

    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/users/{user}', [UserController::class, 'edit'])->name('posts.edituser');
    Route::put('/users/{user}', [UserController::class, 'updateUser'])->name('posts.updateUser');
});

Route::middleware(['auth', 'role:user', 'prevent-back-history'])->group(function () {
    Route::get('/user/dashboard', [UserController::class, 'userDashboard'])->name('user.dashboard');

});
