<?php

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Inertia\Testing\AssertableInertia;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
});

it('shows enrolled courses on dashboard', function () {
    $student = User::factory()->create(['role' => 'student']);
    $course = Course::factory()->published()->create();
    Enrollment::factory()->create([
        'user_id' => $student->id,
        'course_id' => $course->id,
    ]);

    $this->actingAs($student)
        ->get('/dashboard')
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('dashboard')
                ->has('enrolledCourses.data', 1)
        );
});

it('shows teaching courses for instructor', function () {
    $instructor = User::factory()->create(['role' => 'instructor']);
    Course::factory()->count(2)->create([
        'instructor_id' => $instructor->id,
    ]);

    $this->actingAs($instructor)
        ->get('/dashboard')
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('dashboard')
                ->has('teachingCourses.data', 2)
        );
});

it('shows empty state when no enrollments', function () {
    $student = User::factory()->create(['role' => 'student']);

    $this->actingAs($student)
        ->get('/dashboard')
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->has('enrolledCourses.data', 0)
        );
});
