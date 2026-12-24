<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;


Route::get('/', function () {
    return redirect('/students');
});

// Everyone can see the list
Route::get('/students', [StudentController::class, 'index'])->name('students.index');

// Only the teacher can add, edit and delete
Route::middleware('teacher')->group(function () {
    Route::resource('students', StudentController::class)->except(['index', 'show']);
});

// Practice links: turn teacher mode on and off
Route::get('/teacher/on', function () {
    session(['is_teacher' => true]);
    return redirect('/students')->with('success', 'Teacher mode is ON.');
});

Route::get('/teacher/off', function () {
    session()->forget('is_teacher');
    return redirect('/students')->with('success', 'Teacher mode is OFF.');
});
