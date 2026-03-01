<?php

use App\Models\Course;
use App\Models\User;
use App\Models\Enrollment;
use Inertia\Testing\AssertableInertia;

it('displays published courses only', function () {
    // Buat 3 published + 2 draft → hanya 3 yang tampil
    Course::factory()->published()->count(3)->create();
    Course::factory()->unpublished()->count(2)->create();

    $this->get('/courses')
        ->assertOk()           // HTTP 200
        ->assertInertia(       // Verifikasi response Inertia
            fn (AssertableInertia $page) => $page
                ->component('course/index')       // Render halaman ini
                ->has('courses.data', 3)          // Hanya 3 kursus (yang published)
        );
});

it('includes instructor data without sensitive fields', function () {
    // KEAMANAN: pastikan email dan password tidak bocor ke frontend
    $instructor = User::factory()->create([
        'role' => 'instructor',
        'name' => 'Budi Santoso',
    ]);
    Course::factory()->published()->create(['instructor_id' => $instructor->id]);

    $this->get('/courses')
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('course/index')
                ->where('courses.data.0.instructor.name', 'Budi Santoso')
                ->missing('courses.data.0.instructor.password')  // ❌ Harus TIDAK ADA
                ->missing('courses.data.0.instructor.email')     // ❌ Harus TIDAK ADA
        );
});

it('shows course detail with lessons', function () {
    $course = Course::factory()->published()->create();
    \App\Models\Lesson::factory()->count(4)->create(['course_id' => $course->id]);

    // Akses detail kursus via slug
    $this->get("/courses/{$course->slug}")
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('course/show')          // Render halaman show
                ->has('course.data')                 // Ada data kursus
                ->where('course.data.title', $course->title)
                ->has('lessons.data', 4)             // Ada 4 lesson
        );
});

it('shows enrolled status for authenticated student', function () {
    $student = User::factory()->create(['role' => 'student']);
    $course = Course::factory()->published()->create();
    Enrollment::factory()->create([
        'user_id' => $student->id,
        'course_id' => $course->id,
    ]);

    $this->actingAs($student)
        ->get("/courses/{$course->slug}")
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->where('isEnrolled', true)  // Student sudah enrolled
        );
});

it('shows not enrolled for guest', function () {
    $course = Course::factory()->published()->create();

    $this->get("/courses/{$course->slug}")
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->where('isEnrolled', false)  // Guest belum enrolled
        );
});
