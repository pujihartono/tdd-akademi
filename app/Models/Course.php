<?php

namespace App\Models;

use Database\Factories\CourseFactory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    /** @use HasFactory<CourseFactory> */
    use HasFactory;

    // Kolom yang boleh diisi via mass assignment (create/update)
    protected $fillable = [
        'instructor_id',
        'title',
        'slug',
        'description',
        'price',
        'published_at',
    ];

    /**
     * Cast: konversi tipe data otomatis saat baca/tulis dari DB.
     * - price → selalu string format "49.99" (bukan float yang bisa rounding error)
     * - published_at → Carbon object (bisa diformat tanggal dengan mudah)
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'published_at' => 'datetime',
        ];
    }

    /** Instructor yang membuat kursus ini. */
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    /** Daftar lesson di kursus ini. */
    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class);
    }

    /** Daftar enrollment (pendaftaran) di kursus ini. */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    // -------------------------------------------------------------------------
    // Local Scopes
    // -------------------------------------------------------------------------

    /**
     * Hanya kursus yang sudah dipublish.
     */
    public function scopeWherePublished(Builder $query): void
    {
        $query->whereNotNull('published_at');
    }

    // -------------------------------------------------------------------------
    // Static Query Methods
    // -------------------------------------------------------------------------

    /**
     * Ambil daftar kursus published untuk halaman katalog.
     * Query ini tidak mengandung business rule, hanya presentasi data.
     */
    public static function getPublished(int $perPage = 9): LengthAwarePaginator
    {
        return static::query()
            ->with('instructor')
            ->withCount('lessons')
            ->wherePublished()
            ->latest('published_at')
            ->paginate($perPage);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    public function isPublished(): bool
    {
        return $this->published_at !== null;
    }
}
