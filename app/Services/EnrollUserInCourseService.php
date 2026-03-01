<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;

/**
 * Service Class: memisahkan business logic dari controller.
 *
 * Mengapa pakai Service?
 * - Controller hanya handle HTTP request/response (thin controller).
 * - Logic "boleh enroll atau tidak" ada di sini (bisa di-test terpisah).
 * - Bisa dipanggil dari controller, job, command, dll.
 */
class EnrollUserInCourseService
{
    /**
     * Enroll a user in a course using a database transaction.
     *
     * @param User $user
     * @param Course $course
     * @return Enrollment
     * @throws Exception
     */
    public function execute(User $user, Course $course): Enrollment
    {
        return DB::transaction(function () use ($user, $course) {
            // === VERIFIKASI 1: Instruktur tidak boleh mendaftar di kursusnya sendiri ===
            if ($course->instructor_id === $user->id) {
                throw new Exception('Anda adalah instruktur kursus ini. Tidak perlu mendaftar.');
            }

            // === VERIFIKASI 2: Cek apakah user sudah terdaftar sebelumnya ===
            $existingEnrollment = Enrollment::where('user_id', $user->id)
                ->where('course_id', $course->id)
                ->first();

            if ($existingEnrollment) {
                throw new Exception('Anda sudah terdaftar di kursus ini.');
            }

            // Create enrollment
            return Enrollment::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'enrolled_at' => now(),
            ]);
        });
    }
}
