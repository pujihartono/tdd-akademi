<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LessonResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'video_url' => $this->video_url,
            'content' => $this->content,
            'order' => $this->order,

            'comments' => CommentResource::collection(
                $this->whenLoaded('comments')
            ),
        ];
    }
}
