<?php

namespace App\Events;

use App\Models\Comment;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

// Menggunakan ShouldBroadcastNow agar real-time instan tanpa antrean worker tambahan,
// sangat efisien untuk arsitektur server tunggal sederhana.
class CommentPosted implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Data yang akan dikirim ke frontend.
     */
    public array $commentData;

    public function __construct(public Comment $comment)
    {
        // Eager load user agar frontend bisa menampilkan nama/avatar
        $this->comment->load('user');

        // Format data yang dikirim agar aman dan bersih
        $this->commentData = [
            'id' => $this->comment->id,
            'body' => $this->comment->body,
            'lesson_id' => $this->comment->lesson_id,
            'user' => [
                'id' => $this->comment->user->id,
                'name' => $this->comment->user->name,
            ],
            'created_at' => $this->comment->created_at->toIso8601String(),
        ];
    }

    /**
     * Tentukan channel broadcast.
     * Gunakan PrivateChannel agar hanya user yang berhak (enrolled/instructor) yang bisa listen.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('lesson.'.$this->comment->lesson_id),
        ];
    }

    /**
     * Nama event yang didengarkan oleh frontend.
     */
    public function broadcastAs(): string
    {
        return 'comment.posted';
    }
}
