<?php

namespace App\Services;

use App\Events\CommentPosted;
use App\Models\Comment;
use App\Models\Lesson;
use Illuminate\Support\Facades\Log;

class CommentService
{
    /**
     * Simpan komentar baru pada lesson dan broadcast ke Reverb.
     *
     * Broadcast diletakkan di sini (bukan controller) agar:
     * - Mudah di-test tanpa HTTP layer
     * - Bisa dipanggil ulang dari tempat lain (misal: API controller)
     */
    public function store(Lesson $lesson, int $userId, string $body): Comment
    {
        $comment = $lesson->comments()->create([
            'user_id' => $userId,
            'body' => $body,
        ]);

        // Broadcast adalah operasi eksternal (Reverb/WebSocket) yang bisa gagal
        // secara independen. Komentar yang sudah tersimpan di DB tidak boleh
        // ikut gagal hanya karena Reverb down atau koneksi terputus.
        try {
            broadcast(new CommentPosted($comment));
        } catch (\Throwable $e) {
            Log::warning('Broadcast CommentPosted gagal', [
                'comment_id' => $comment->id,
                'lesson_id' => $lesson->id,
                'error' => $e->getMessage(),
            ]);
        }

        return $comment;
    }
}
