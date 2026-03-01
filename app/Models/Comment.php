<?php

namespace App\Models;

use Database\Factories\CommentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    /** @use HasFactory<CommentFactory> */
    use HasFactory;

    protected $fillable = ['user_id', 'lesson_id', 'body'];

    /** User yang menulis komentar ini. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Lesson tempat komentar ini berada. */
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }
}
