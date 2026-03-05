<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /**
     * Kursus yang diajar oleh instructor ini.
     * Relasi: User (instructor) hasMany Course.
     */
    public function courses(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        // 'instructor_id' = nama kolom foreign key di tabel courses
        return $this->hasMany(\App\Models\Course::class, 'instructor_id');
    }

    /**
     * Data enrollment (pendaftaran) milik user ini.
     * Relasi: User hasMany Enrollment.
     */
    public function enrollments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Enrollment::class);
    }

    /**
     * Kursus yang di-enroll via tabel pivot enrollments.
     * Shortcut: $user->enrolledCourses (langsung dapat Course, bukan Enrollment).
     */
    public function enrolledCourses(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(\App\Models\Course::class, 'enrollments')
            ->withPivot('enrolled_at');  // Sertakan kolom tambahan dari pivot
    }

    /**
     * Komentar yang ditulis user ini.
     */
    public function comments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Comment::class);
    }

    /**
     * Lesson yang sudah diselesaikan user ini.
     */
    public function lessonCompletions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\LessonCompletion::class);
    }

    /**
     * Sertifikat yang dimiliki user ini.
     */
    public function certificates(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Certificate::class);
    }

    /**
     * Instruktur di kelas terkait
     */
    public function instructedCourses(): HasMany
    {
        return $this->hasMany(Course::class, 'instructor_id');
    }

    // -------------------------------------------------------------------------
    // Domain Methods
    // -------------------------------------------------------------------------

    /**
     * Ambil kursus yang di-enroll beserta relasi yang dibutuhkan di dashboard.
     * Query ini milik User, bukan tanggung jawab controller.
     *
     * @return Collection<int, Course>
     */
    public function getEnrolledCourses(): Collection
    {
        return $this->enrolledCourses()
            ->with('instructor')
            ->withCount('lessons')
            ->get();
    }

    /**
     * Ambil kursus yang diajar beserta statistik yang dibutuhkan di dashboard.
     *
     * @return Collection<int, Course>
     */
    public function getTeachingCourses(): Collection
    {
        return $this->instructedCourses()
            ->withCount(['lessons', 'enrollments'])
            ->get();
    }

    /**
     * Ambil ID lesson yang sudah diselesaikan user di suatu kursus.
     *
     * @return array<int>
     */
    public function completedLessonIdsForCourse(Course $course): array
    {
        return $this->lessonCompletions()
            ->whereIn('lesson_id', $course->lessons->pluck('id'))
            ->pluck('lesson_id')
            ->all();
    }

    /**
     * Ambil sertifikat user untuk kursus tertentu.
     * Null jika belum mendapat sertifikat.
     */
    public function certificateFor(Course $course): ?Certificate
    {
        return $this->certificates()
            ->where('course_id', $course->id)
            ->first();
    }
}
