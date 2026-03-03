<?php

use App\Models\Comment;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Support\Facades\Event;

it('allows enrolled student to post comment', function () {
    // Arrange: student enrolled + lesson
    $student = User::factory()->create(['role' => 'student']);
    $course = Course::factory()->published()->create();
    $lesson = Lesson::factory()->create(['course_id' => $course->id]);
    Enrollment::factory()->create([
        'user_id' => $student->id,
        'course_id' => $course->id,
    ]);

    // Fake events agar broadcasting tidak benar-benar kirim
    Event::fake();

    // Act: POST komentar
    $this->actingAs($student)
        ->post("/courses/{$course->slug}/lessons/{$lesson->id}/comments", [
            'body' => 'This is a great lesson!',
        ])
        ->assertRedirect();

    // Assert: komentar tersimpan di database
    $this->assertDatabaseHas('comments', [
        'user_id' => $student->id,
        'lesson_id' => $lesson->id,
        'body' => 'This is a great lesson!',
    ]);
});

it('validates comment body is required', function () {
    $student = User::factory()->create(['role' => 'student']);
    $course = Course::factory()->published()->create();
    $lesson = Lesson::factory()->create(['course_id' => $course->id]);
    Enrollment::factory()->create([
        'user_id' => $student->id,
        'course_id' => $course->id,
    ]);

    // Act: POST tanpa body → harus validasi error
    $this->actingAs($student)
        ->post("/courses/{$course->slug}/lessons/{$lesson->id}/comments", [
            'body' => '', // Kosong
        ])
        ->assertSessionHasErrors('body');
});

it('prevents non-enrolled user from commenting', function () {
    $student = User::factory()->create(['role' => 'student']);
    $course = Course::factory()->published()->create();
    $lesson = Lesson::factory()->create(['course_id' => $course->id]);
    // Sengaja TIDAK enroll

    $this->actingAs($student)
        ->post("/courses/{$course->slug}/lessons/{$lesson->id}/comments", [
            'body' => 'Should not work',
        ])
        ->assertForbidden();

    expect(Comment::count())->toBe(0);
});
