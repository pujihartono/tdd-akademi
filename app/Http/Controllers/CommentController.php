<?php

namespace App\Http\Controllers;

use App\Events\CommentPosted;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Course $course, Lesson $lesson)
    {
        $validated = $request->validate([
            'body' => 'required|string|max:1000',
        ]);

        // Cek otorisasi (pastikan user berhak komentar)
        // Idealnya gunakan Policy, tapi ini logika inline untuk pragmatisme
        $isInstructor = $course->instructor_id === $request->user()->id;
        $isEnrolled = $request->user()->enrollments()->where('course_id', $course->id)->exists();

        abort_if(! $isInstructor && ! $isEnrolled, 403, 'Unauthorized action.');

        $comment = $lesson->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        // Trigger event ke Reverb
        broadcast(new CommentPosted($comment));

        // Return back jika lewat Inertia normal
        return back();
    }
}
