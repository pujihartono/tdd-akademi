<?php

namespace App\Policies;

use App\Models\Lesson;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class LessonPolicy
{
    use HandlesAuthorization;

    /**
     * User boleh melihat lesson jika:
     * - Dia instructor kursus tersebut, ATAU
     * - Dia sudah enrolled di kursus tersebut
     */
    public function view(User $user, Lesson $lesson): bool
    {
        $course = $lesson->course;

        if ($course->instructor_id === $user->id) {
            return true;
        }

        return $user->enrollments()
            ->whereCourseId($course->id)
            ->exists();
    }

    /**
     * User boleh menandai lesson selesai hanya jika enrolled
     * (instructor tidak perlu menandai lesson sebagai selesai).
     */
    public function complete(User $user, Lesson $lesson): bool
    {
        return $user->enrollments()
            ->whereCourseId($lesson->course_id)
            ->exists();
    }
}
