<?php

namespace App\Models;

use Database\Factories\LessonFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model
{
    /** @use HasFactory<LessonFactory> */
    use HasFactory;

    protected $fillable = ['course_id', 'title', 'video_url', 'content', 'order'];

    /** Kursus yang memiliki lesson ini. */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /** Komentar di lesson ini. */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /** Lessom yang yang sudah selesai */
    public function completions(): HasMany
    {
        return $this->hasMany(LessonCompletion::class);
    }

    // -------------------------------------------------------------------------
    // Domain Methods
    // -------------------------------------------------------------------------

    /**
     * Ambil lesson sebelumnya dalam kursus (berdasarkan order).
     * Query ini berkaitan langsung dengan Lesson, tepat berada di model.
     */
    public function previousLesson(): ?self
    {
        return $this->course->lessons
            ->sortBy('order')
            ->values()
            ->filter(fn (self $l) => $l->order < $this->order)
            ->last();
    }

    /**
     * Ambil lesson berikutnya dalam kursus (berdasarkan order).
     */
    public function nextLesson(): ?self
    {
        return $this->course->lessons
            ->sortBy('order')
            ->values()
            ->filter(fn (self $l) => $l->order > $this->order)
            ->first();
    }

    /**
     * Load komentar lesson beserta relasi user-nya (untuk ditampilkan di halaman lesson).
     */
    public function loadComments(): self
    {
        return $this->load(['comments' => fn ($query) => $query->oldest()->with('user:id,name,role')]);
    }
}
