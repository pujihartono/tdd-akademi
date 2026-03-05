<?php

namespace App\Http\Controllers;

use App\Http\Resources\CourseResource;
use App\Http\Resources\LessonResource;
use App\Models\Course;
use App\Services\CourseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class CourseController extends Controller
{
    public function __construct(
        private readonly CourseService $courseService,
    ) {}

    /**
     * Katalog: daftar kursus yang sudah dipublish.
     * Bisa diakses siapa saja (guest maupun logged-in user).
     */
    public function index(): Response
    {
        Gate::authorize('viewAny', Course::class);

        return Inertia::render('course/index', [
            // CourseResource::collection() memfilter data via Resource
            'courses' => CourseResource::collection(Course::getPublished()),
        ]);
    }

    /**
     * Detail kursus: informasi lengkap + daftar lesson.
     * Route binding via slug: /courses/{course:slug}
     */
    public function show(Course $course, Request $request): Response
    {
        Gate::authorize('view', $course);
        // Load relasi yang dibutuhkan (eager loading)
        $course->loadMissing('instructor', 'lessons');

        $user = $request->user(); // null jika guest

        // Cek apakah user saat ini sudah enrolled
        $isEnrolled = $this->courseService->isEnrolled($course, $user);
        $completedLessonIds = $isEnrolled ? $user->completedLessonIdsForCourse($course) : [];
        $certificate = $user?->certificateFor($course);

        return Inertia::render('course/show', [
            'course' => new CourseResource($course),
            'lessons' => LessonResource::collection($course->lessons),
            'isEnrolled' => $isEnrolled,
            'completedLessonIds' => $completedLessonIds,
            'certificate' => $certificate,
        ]);
    }
}
