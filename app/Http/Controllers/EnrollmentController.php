<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Services\EnrollUserInCourseService;
use Exception;

class EnrollmentController extends Controller
{
    public function store(Course $course, EnrollUserInCourseService $enrollUserInCourseService)
    {
        try {
            $enrollUserInCourseService->execute(auth()->user(), $course);
            return redirect()->route('courses.show', $course->slug)
                ->with('success', 'Selamat! Anda berhasil terdaftar di kursus ini.');
        } catch (Exception $e) {
            return redirect()->route('courses.show', $course->slug)
                ->with('error', $e->getMessage());
        }
    }
}
