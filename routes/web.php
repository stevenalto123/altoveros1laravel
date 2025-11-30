<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/users',[UserController::class,'loadAllUsers'])->name('user.index');
Route::get('/add/user',[UserController::class,'loadAddUserForm'])->name('user.add');
Route::post('/add/user',[UserController::class,'AddUser'])->name('AddUser');
Route::get('/edit/{id}',[UserController::class,'loadEditForm'])->name('user.edit');
Route::post('/edit/user',[UserController::class,'EditUser'])->name('EditUser');

Route::delete('/delete/{id}',[UserController::class,'deleteUser'])->name('user.delete');