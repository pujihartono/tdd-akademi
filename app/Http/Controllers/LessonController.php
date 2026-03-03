<?php

namespace App\Http\Controllers;

use App\Http\Resources\CourseResource;
use App\Http\Resources\LessonResource;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonCompletion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class LessonController extends Controller
{
    /**
     * Tampilkan halaman lesson.
     * Hanya bisa diakses oleh enrolled student atau instructor.
     */
    public function show(Course $course, Lesson $lesson, Request $request): Response|RedirectResponse
    {
        $user = $request->user();

        // --- Access Control ---
        // Cek: apakah lesson ini milik course ini?
        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        // Cek: apakah user enrolled atau instructor?
        $isInstructor = $user && $course->instructor_id === $user->id;
        $isEnrolled = $user && $user->enrollments()
                ->where('course_id', $course->id)->exists();

        if (! $isInstructor && ! $isEnrolled) {
            return redirect()
                ->route('courses.show', $course)
                ->with('error', 'You must enroll to access this lesson.');
        }

        // --- Data untuk Frontend ---
        $course->load('lessons'); // Load semua lesson (untuk navigasi sidebar)

        // Ambil daftar lesson yang sudah diselesaikan
        $completedLessonIds = $user
            ? $user->lessonCompletions()
                ->whereIn('lesson_id', $course->lessons->pluck('id'))
                ->pluck('lesson_id')
                ->toArray()
            : [];

        // Hitung progress: persentase lesson yang sudah selesai
        $totalLessons = $course->lessons->count();
        $completedCount = count($completedLessonIds);
        $progressPercent = $totalLessons > 0
            ? round(($completedCount / $totalLessons) * 100)
            : 0;

        // Cek sertifikat
        $certificate = $user
            ? Certificate::where('user_id', $user->id)
                ->where('course_id', $course->id)
                ->first()
            : null;

        // Cari prev/next lesson untuk navigasi
        $allLessons = $course->lessons->sortBy('id')->values();
        $currentIndex = $allLessons->search(fn ($l) => $l->id === $lesson->id);
        $prevLesson = $currentIndex > 0 ? $allLessons[$currentIndex - 1] : null;
        $nextLesson = $currentIndex < $allLessons->count() - 1
            ? $allLessons[$currentIndex + 1]
            : null;

        $lesson->load(['comments' => function ($query) {
            $query->oldest()->with('user:id,name');
        }]);

        return Inertia::render('lesson/show', [
            'course' => new CourseResource($course),
            'lesson' => new LessonResource($lesson),
            'lessons' => LessonResource::collection($course->lessons),
            'completedLessonIds' => $completedLessonIds,
            'progressPercent' => $progressPercent,
            'certificate' => $certificate,
            'prevLesson' => $prevLesson ? new LessonResource($prevLesson) : null,
            'nextLesson' => $nextLesson ? new LessonResource($nextLesson) : null,
        ]);
    }

    /**
     * Tandai lesson sebagai selesai.
     *
     * firstOrCreate = idempotent: jika sudah ada, tidak buat duplikat.
     * Setelah menandai, cek apakah SEMUA lesson sudah selesai → buat sertifikat.
     */
    public function complete(Course $course, Lesson $lesson, Request $request): RedirectResponse
    {
        $user = $request->user();

        // Validasi: lesson harus milik course ini
        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        // Validasi: user harus enrolled
        $isEnrolled = $user->enrollments()
            ->where('course_id', $course->id)->exists();

        if (! $isEnrolled) {
            return back()->with('error', 'You must enroll first.');
        }

        // firstOrCreate = cari dulu, kalau belum ada baru buat
        // Ini membuatnya IDEMPOTENT — aman dipanggil berkali-kali
        LessonCompletion::firstOrCreate([
            'user_id' => $user->id,
            'lesson_id' => $lesson->id,
        ]);

        // --- Cek apakah semua lesson sudah selesai ---
        $totalLessons = $course->lessons()->count();
        $completedCount = $user->lessonCompletions()
            ->whereIn('lesson_id', $course->lessons()->pluck('id'))
            ->count();

        if ($completedCount >= $totalLessons) {
            // Semua selesai → buat sertifikat (jika belum ada)
            Certificate::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'course_id' => $course->id,
                ],
                [
                    // Generate nomor sertifikat unik: ACAD-XXXXXXXX
                    'certificate_number' => 'ACAD-' . Str::upper(Str::random(8)),
                ]
            );
        }

        return back()->with('success', 'Lesson marked as complete!');
    }
}
