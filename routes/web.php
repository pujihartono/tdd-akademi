<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\LessonController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::inertia('/', 'welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/courses/{course:slug}/enroll', [EnrollmentController::class, 'store'])
        ->middleware('auth')
        ->name('courses.enroll');

    // Tampilkan halaman lesson
    Route::get(
        '/courses/{course:slug}/lessons/{lesson}',
        [LessonController::class, 'show']
    )->name('lessons.show');

    // Tandai lesson selesai
    Route::post(
        '/courses/{course:slug}/lessons/{lesson}/complete',
        [LessonController::class, 'complete']
    )->name('lessons.complete');

    Route::post('/courses/{course:slug}/lessons/{lesson}/comments',
        [CommentController::class, 'store']
    )->name('comments.store');
});

Route::get('/courses', [CourseController::class, 'index'])
    ->name('courses.index');

// {course:slug} = route model binding via kolom 'slug' (bukan id)
Route::get('/courses/{course:slug}', [CourseController::class, 'show'])
    ->name('courses.show');

require __DIR__.'/settings.php';
