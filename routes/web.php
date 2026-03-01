<?php

use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::inertia('/', 'welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

Route::get('/courses', [CourseController::class, 'index'])
    ->name('courses.index');

// {course:slug} = route model binding via kolom 'slug' (bukan id)
Route::get('/courses/{course:slug}', [CourseController::class, 'show'])
    ->name('courses.show');

require __DIR__.'/settings.php';
