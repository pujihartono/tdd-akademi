<?php

use App\Models\Course;
use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonCompletion;
use App\Models\User;
use Inertia\Testing\AssertableInertia;

it('shows lesson page to enrolled student', function () {
    // Arrange: student enrolled di kursus yang punya lesson
    $student = User::factory()->create(['role' => 'student']);
    $course = Course::factory()->published()->create();
    $lesson = Lesson::factory()->create(['course_id' => $course->id]);
    Enrollment::factory()->create([
        'user_id' => $student->id,
        'course_id' => $course->id,
    ]);

    // Act & Assert: bisa akses halaman lesson
    $this->actingAs($student)
        ->get("/courses/{$course->slug}/lessons/{$lesson->id}")
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('lesson/show')
                ->has('lesson.data')
                ->where('lesson.data.title', $lesson->title)
        );
});

it('denies access to non-enrolled student', function () {
    // Student TIDAK enrolled → harus ditolak
    $student = User::factory()->create(['role' => 'student']);
    $course = Course::factory()->published()->create();
    $lesson = Lesson::factory()->create(['course_id' => $course->id]);

    $this->actingAs($student)
        ->get("/courses/{$course->slug}/lessons/{$lesson->id}")
        ->assertRedirect()
        ->assertSessionHas('error');
});

it('allows marking lesson as complete', function () {
    // Arrange
    $student = User::factory()->create(['role' => 'student']);
    $course = Course::factory()->published()->create();
    $lesson = Lesson::factory()->create(['course_id' => $course->id]);
    Enrollment::factory()->create([
        'user_id' => $student->id,
        'course_id' => $course->id,
    ]);

    // Act: kirim POST mark complete
    $this->actingAs($student)
        ->post("/courses/{$course->slug}/lessons/{$lesson->id}/complete")
        ->assertRedirect();

    // Assert: data completion tersimpan
    $this->assertDatabaseHas('lesson_completions', [
        'user_id' => $student->id,
        'lesson_id' => $lesson->id,
    ]);
});

it('handles idempotent completion (marking twice)', function () {
    // Menandai lesson selesai 2x harus aman (tidak duplikat)
    $student = User::factory()->create(['role' => 'student']);
    $course = Course::factory()->published()->create();
    $lesson = Lesson::factory()->create(['course_id' => $course->id]);
    Enrollment::factory()->create([
        'user_id' => $student->id,
        'course_id' => $course->id,
    ]);

    // Mark complete dua kali
    $this->actingAs($student)
        ->post("/courses/{$course->slug}/lessons/{$lesson->id}/complete");
    $this->actingAs($student)
        ->post("/courses/{$course->slug}/lessons/{$lesson->id}/complete");

    // Tetap hanya 1 record
    expect(LessonCompletion::count())->toBe(1);
});

it('auto-generates certificate when all lessons completed', function () {
    // Arrange: kursus dengan 2 lesson
    $student = User::factory()->create(['role' => 'student']);
    $course = Course::factory()->published()->create();
    $lesson1 = Lesson::factory()->create(['course_id' => $course->id]);
    $lesson2 = Lesson::factory()->create(['course_id' => $course->id]);
    Enrollment::factory()->create([
        'user_id' => $student->id,
        'course_id' => $course->id,
    ]);

    // Act: selesaikan semua lesson
    $this->actingAs($student)
        ->post("/courses/{$course->slug}/lessons/{$lesson1->id}/complete");
    $this->actingAs($student)
        ->post("/courses/{$course->slug}/lessons/{$lesson2->id}/complete");

    // Assert: sertifikat otomatis dibuat
    $certificate = Certificate::where('user_id', $student->id)
        ->where('course_id', $course->id)
        ->first();

    expect($certificate)->not->toBeNull();
    expect($certificate->certificate_number)->toStartWith('ACAD-');
});
