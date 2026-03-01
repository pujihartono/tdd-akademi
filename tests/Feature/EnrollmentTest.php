<?php

// Test enrollment mencakup:
// 1. Happy path: siswa berhasil enroll
// 2. Edge case: tidak boleh enroll dua kali
// 3. Edge case: instructor tidak boleh enroll di kursusnya sendiri
// 4. Edge case: guest harus login dulu

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;

it('allows student to enroll in a published course', function () {
    // Arrange: buat siswa dan kursus
    $student = User::factory()->create(['role' => 'student']);
    $course = Course::factory()->published()->create();

    // Act: kirim POST request enrollment (sebagai siswa)
    $response = $this->actingAs($student)
        ->post("/courses/{$course->slug}/enroll");

    // Assert: redirect kembali + flash message sukses
    $response->assertRedirect();
    $response->assertSessionHas('success');

    // Assert: data enrollment tersimpan di database
    $this->assertDatabaseHas('enrollments', [
        'user_id' => $student->id,
        'course_id' => $course->id,
    ]);
});

it('prevents duplicate enrollment', function () {
    // Arrange: siswa sudah enrolled
    $student = User::factory()->create(['role' => 'student']);
    $course = Course::factory()->published()->create();
    Enrollment::factory()->create([
        'user_id' => $student->id,
        'course_id' => $course->id,
    ]);

    // Act: coba enroll lagi
    $response = $this->actingAs($student)
        ->post("/courses/{$course->slug}/enroll");

    // Assert: redirect + flash error (bukan exception)
    $response->assertRedirect();
    $response->assertSessionHas('error');

    // Assert: tetap hanya 1 enrollment di database
    expect(Enrollment::count())->toBe(1);
});

it('prevents instructor from enrolling in own course', function () {
    // Arrange: instructor + kursus miliknya
    $instructor = User::factory()->create(['role' => 'instructor']);
    $course = Course::factory()->published()->create([
        'instructor_id' => $instructor->id,
    ]);

    // Act: instructor coba enroll ke kursusnya sendiri
    $response = $this->actingAs($instructor)
        ->post("/courses/{$course->slug}/enroll");

    // Assert: ditolak
    $response->assertRedirect();
    $response->assertSessionHas('error');
    expect(Enrollment::count())->toBe(0);
});

it('requires authentication to enroll', function () {
    // Arrange: kursus published
    $course = Course::factory()->published()->create();

    // Act: guest (tidak login) coba enroll
    $response = $this->post("/courses/{$course->slug}/enroll");

    // Assert: redirect ke login
    $response->assertRedirect('/login');
});
