<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::view('/login', 'auth.login')->name('login.page');
Route::view('/register', 'auth.register')->name('register.page');
Route::view('/dashboard', 'dashboard')->name('dashboard.page');
Route::view('/students', 'students.index')->name('students.page');
Route::view('/courses', 'courses.index')->name('courses.page');
Route::view('/enrollments', 'enrollments.index')->name('enrollments.page');
