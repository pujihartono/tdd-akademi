<?php

use App\Models\Lesson;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('lesson.{lessonId}', function (User $user, int $lessonId) {
    $lesson = Lesson::findOrFail($lessonId);

    // Logika otorisasi: Izinkan jika instruktur atau murid yang terdaftar
    $isInstructor = $lesson->course->instructor_id === $user->id;
    $isEnrolled = $user->enrollments()->where('course_id', $lesson->course_id)->exists();

    return $isInstructor || $isEnrolled;
});
