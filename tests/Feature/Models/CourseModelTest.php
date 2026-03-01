<?php

use App\Models\Course;
use App\Models\User;
use App\Models\Lesson;
use App\Models\Enrollment;

it('belongs to an instructor', function () {
    // Setiap Course HARUS dimiliki oleh satu User (instructor)
    $instructor = User::factory()->create(['role' => 'instructor']);
    $course = Course::factory()->create(['instructor_id' => $instructor->id]);

    // Relasi "instructor" mengembalikan User yang membuat kursus
    expect($course->instructor->id)->toBe($instructor->id);
    expect($course->instructor->name)->toBe($instructor->name);
});

it('has many lessons', function () {
    // Satu Course bisa punya banyak Lesson
    $course = Course::factory()->create();
    Lesson::factory()->count(3)->create(['course_id' => $course->id]);

    expect($course->lessons)->toHaveCount(3);
});

it('has many enrollments', function () {
    // Satu Course bisa punya banyak pendaftar
    $course = Course::factory()->create();
    $students = User::factory()->count(2)->create(['role' => 'student']);

    foreach ($students as $student) {
        Enrollment::factory()->create([
            'user_id' => $student->id,
            'course_id' => $course->id,
        ]);
    }

    expect($course->enrollments)->toHaveCount(2);
});

it('casts price to decimal and published_at to datetime', function () {
    // Cast memastikan tipe data konsisten di PHP
    $course = Course::factory()->create([
        'price' => 49.99,
        'published_at' => '2025-06-15 10:00:00',
    ]);

    // Refresh dari database untuk memastikan cast bekerja
    $course->refresh();

    // decimal:2 → disimpan sebagai string "49.99"
    expect($course->price)->toBeString();

    // datetime → dikonversi ke Carbon (library tanggal Laravel)
    expect($course->published_at)->toBeInstanceOf(
        \Carbon\CarbonImmutable::class
    );
});
