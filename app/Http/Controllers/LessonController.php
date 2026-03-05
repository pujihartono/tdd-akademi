<?php

namespace App\Http\Controllers;

use App\Http\Resources\CourseResource;
use App\Http\Resources\LessonResource;
use App\Models\Course;
use App\Models\Lesson;
use App\Services\LessonService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class LessonController extends Controller
{
    public function __construct(
        private readonly LessonService $lessonService,
    ) {}

    /**
     * Tampilkan halaman lesson.
     * Hanya bisa diakses oleh enrolled student atau instructor.
     *
     * Otorisasi → LessonPolicy::view()
     */
    public function show(Course $course, Lesson $lesson, Request $request): Response|RedirectResponse
    {
        $user = $request->user();

        // can() menggunakan LessonPolicy::view() di balik layar,
        if (! $user->can('view', $lesson)) {
            return redirect()
                ->route('courses.show', $course)
                ->with('error', 'You must enroll to access this lesson.');
        }

        $course->loadMissing('lessons');
        $lesson->loadComments();

        $completedLessonIds = $user->completedLessonIdsForCourse($course);

        return Inertia::render('lesson/show', [
            'course' => new CourseResource($course),
            'lesson' => new LessonResource($lesson),
            'lessons' => LessonResource::collection($course->lessons),
            'completedLessonIds' => $completedLessonIds,
            'progressPercent' => $this->lessonService->getProgressPercent($course, $completedLessonIds),
            'certificate' => $user->certificateFor($course),
            'prevLesson' => ($prev = $lesson->previousLesson()) ? new LessonResource($prev) : null,
            'nextLesson' => ($next = $lesson->nextLesson()) ? new LessonResource($next) : null,
        ]);
    }

    /**
     * Tandai lesson sebagai selesai.
     *
     * Otorisasi → LessonPolicy::complete()
     * Logika    → LessonService::markComplete()
     */
    public function complete(Course $course, Lesson $lesson, Request $request): RedirectResponse
    {
        Gate::authorize('complete', $lesson);

        $this->lessonService
            ->markComplete($course, $lesson, $request->user());

        return back()->with('success', 'Lesson marked as complete!');
    }
}
