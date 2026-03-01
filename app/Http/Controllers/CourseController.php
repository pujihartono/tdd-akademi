<?php

namespace App\Http\Controllers;

use App\Http\Resources\CourseResource;
use App\Http\Resources\LessonResource;
use App\Models\Certificate;
use App\Models\Course;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CourseController extends Controller
{
    /**
     * Katalog: daftar kursus yang sudah dipublish.
     * Bisa diakses siapa saja (guest maupun logged-in user).
     */
    public function index(): Response
    {
        $courses = Course::query()
            ->with('instructor')          // Eager load relasi instructor
            ->withCount('lessons')         // Hitung jumlah lesson per kursus
            ->whereNotNull('published_at') // Hanya yang sudah published
            ->latest()                     // Terbaru dulu
            ->paginate(9);                 // 9 per halaman (grid 3x3)

        return Inertia::render('course/index', [
            // CourseResource::collection() memfilter data via Resource
            'courses' => CourseResource::collection($courses),
        ]);
    }

    /**
     * Detail kursus: informasi lengkap + daftar lesson.
     * Route binding via slug: /courses/{course:slug}
     */
    public function show(Course $course, Request $request): Response
    {
        // Load relasi yang dibutuhkan (eager loading)
        $course->load('instructor', 'lessons');

        $user = $request->user(); // null jika guest

        // Cek apakah user saat ini sudah enrolled
        $isEnrolled = $user
            ? ($course->instructor_id === $user->id  // Instructor = otomatis akses
                || $user->enrollments()->where('course_id', $course->id)->exists())
            : false;

        // Progress: lesson mana saja yang sudah selesai
        $completedLessonIds = ($user && $isEnrolled)
            ? $user->lessonCompletions()
                ->whereIn('lesson_id', $course->lessons->pluck('id'))
                ->pluck('lesson_id')
                ->toArray()
            : [];

        // Sertifikat (jika ada)
        $certificate = $user
            ? Certificate::where('user_id', $user->id)
                ->where('course_id', $course->id)
                ->first()
            : null;

        return Inertia::render('course/show', [
            'course' => new CourseResource($course),
            'lessons' => LessonResource::collection($course->lessons),
            'isEnrolled' => $isEnrolled,
            'completedLessonIds' => $completedLessonIds,
            'certificate' => $certificate,
        ]);
    }
}
