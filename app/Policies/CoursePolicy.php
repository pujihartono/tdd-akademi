<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CoursePolicy
{
    use HandlesAuthorization;

    /**
     * Siapa saja boleh melihat katalog kursus (termasuk guest).
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Kursus yang sudah dipublish boleh dilihat siapa saja.
     * Kursus draft hanya bisa dilihat oleh instructor pemiliknya.
     */
    public function view(?User $user, Course $course): bool
    {
        if ($course->isPublished()) {
            return true;
        }

        return $user?->id === $course->instructor_id;
    }
}
