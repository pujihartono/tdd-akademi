<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => $this->price,
            'published_at' => $this->published_at?->format('Y-m-d'),
            // whenLoaded = hanya sertakan jika relasi sudah di-load
            'instructor' => new UserResource($this->whenLoaded('instructor')),
            // whenCounted = hanya sertakan jika sudah di-withCount
            'lessons_count' => $this->whenCounted('lessons'),
        ];
    }
}
