<?php

use App\Http\Controllers\Auth\AuthController;


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');
Route::get('/', function () {
    if (!session()->has('user_id')) {
        return redirect()->route('login');
    }
    return redirect()->route('dashboard');
})->name('home');

Route::controller(AuthController::class)->group(function(){
    Route::get('/register','showRegister')->name('register');
    Route::post('/register','register')->name('register.store');
    Route::get('/login','showLogin')->name('login');
    Route::post('/login','login')->name('login.store');
    Route::post('/logout','logout')->name('logout');

});

// Courses CRUD
Route::resource('courses', CourseController::class)
    ->parameters(['courses' => 'id']);

// Students CRUD
Route::resource('students', StudentController::class)
    ->except(['show'])
    ->parameters(['students' => 'id']);



