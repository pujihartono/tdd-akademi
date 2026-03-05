<?php

namespace App\Services;

use App\Models\Course;
use App\Models\User;

class CourseService
{
    /**
     * Cek apakah user sudah enrolled di kursus ini.
     *
     * Business rule:
     * - Guest              → tidak enrolled
     * - Instructor kursus  → otomatis dianggap enrolled (akses penuh)
     * - User biasa         → cek tabel enrollments
     */
    public function isEnrolled(Course $course, ?User $user): bool
    {
        if (! $user) {
            return false;
        }

        if ($course->instructor_id === $user->id) {
            return true;
        }

        return $user->enrollments()
            ->whereCourseId($course->id)
            ->exists();
    }
}
