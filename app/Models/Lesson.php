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

    protected $fillable = ['course_id', 'title', 'video_url', 'content'];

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
}
