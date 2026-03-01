<?php

namespace App\Http\Controllers;

use App\Http\Resources\CourseResource;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Dashboard: tampilkan kursus yang di-enroll dan yang diajar.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        // Kursus yang di-enroll siswa (via relasi belongsToMany)
        $enrolledCourses = $user->enrolledCourses()
            ->with('instructor')
            ->withCount('lessons')
            ->get();

        // Kursus yang diajar (jika user adalah instructor)
        $teachingCourses = $user->courses()
            ->withCount(['lessons', 'enrollments'])
            ->get();

        return Inertia::render('dashboard', [
            'enrolledCourses' => CourseResource::collection($enrolledCourses),
            'teachingCourses' => CourseResource::collection($teachingCourses),
        ]);
    }
}
