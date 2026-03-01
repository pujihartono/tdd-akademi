<?php

// Test ini memastikan model User memiliki relasi yang benar.
// Saat dijalankan sekarang, semua GAGAL karena model Course,
// Lesson, Enrollment, Comment belum dibuat.

use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Comment;

it('has a role attribute', function () {
    // Buat user dengan role instructor menggunakan Factory
    $user = User::factory()->create(['role' => 'instructor']);

    // Pastikan atribut role tersimpan dengan benar
    expect($user->role)->toBe('instructor');
});

it('can have courses as instructor', function () {
    // Skenario: instructor memiliki kursus
    $instructor = User::factory()->create(['role' => 'instructor']);
    $course = Course::factory()->create(['instructor_id' => $instructor->id]);

    // Relasi "courses" harus mengembalikan kursus milik instructor ini
    expect($instructor->courses)->toHaveCount(1);
    expect($instructor->courses->first()->title)->toBe($course->title);
});

it('can have enrollments as student', function () {
    // Skenario: student mendaftar ke kursus
    $student = User::factory()->create(['role' => 'student']);
    $course = Course::factory()->create();

    Enrollment::factory()->create([
        'user_id' => $student->id,
        'course_id' => $course->id,
    ]);

    // Relasi "enrollments" harus mengembalikan data pendaftaran
    expect($student->enrollments)->toHaveCount(1);
});

it('can access enrolled courses via belongsToMany', function () {
    // Skenario: akses kursus via shortcut enrolledCourses
    $student = User::factory()->create(['role' => 'student']);
    $course = Course::factory()->create();

    Enrollment::factory()->create([
        'user_id' => $student->id,
        'course_id' => $course->id,
    ]);

    // Relasi belongsToMany via tabel enrollments
    expect($student->enrolledCourses)->toHaveCount(1);
    expect($student->enrolledCourses->first()->id)->toBe($course->id);
});

it('can have comments', function () {
    $user = User::factory()->create();
    $lesson = \App\Models\Lesson::factory()->create();

    Comment::factory()->create([
        'user_id' => $user->id,
        'lesson_id' => $lesson->id,
    ]);

    expect($user->comments)->toHaveCount(1);
});
