<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonCompletion;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LessonService
{
    /**
     * Hitung persentase progress user di suatu kursus.
     * Logika kalkulasi ini adalah business rule, bukan sekedar query.
     */
    public function getProgressPercent(Course $course, array $completedLessonIds): int
    {
        $totalLessons = $course->lessons->count();

        if ($totalLessons === 0) {
            return 0;
        }

        return (int) round((count($completedLessonIds) / $totalLessons) * 100);
    }

    /**
     * Tandai lesson sebagai selesai (idempotent).
     * Jika semua lesson selesai, buat sertifikat secara otomatis.
     */
    public function markComplete(Course $course, Lesson $lesson, User $user): void
    {
        DB::transaction(function () use ($course, $lesson, $user) {
            LessonCompletion::firstOrCreate([
                'user_id' => $user->id,
                'lesson_id' => $lesson->id,
            ]);

            $this->issuesCertificateIfCompleted($course, $user);
        });
    }

    /**
     * Buat sertifikat jika semua lesson di kursus sudah diselesaikan.
     * Dipisah menjadi method sendiri agar mudah di-test secara terisolasi.
     */
    private function issuesCertificateIfCompleted(Course $course, User $user): void
    {
        $lessonIds = $course->lessons()->pluck('id');
        $totalLessons = $lessonIds->count();
        $completedCount = $user->lessonCompletions()
            ->whereIn('lesson_id', $lessonIds)
            ->count();

        if ($completedCount < $totalLessons) {
            return;
        }

        Certificate::firstOrCreate(
            [
                'user_id' => $user->id,
                'course_id' => $course->id,
            ],
            [
                // Format: ACAD-XXXXXXXX
                'certificate_number' => 'ACAD-'.Str::upper(Str::random(8)),
            ]
        );
    }
}
