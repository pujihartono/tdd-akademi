<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Course;
use App\Models\Lesson;
use App\Services\CommentService;

class CommentController extends Controller
{
    public function __construct(
        private readonly CommentService $commentService,
    ) {}

    public function store(StoreCommentRequest $request, Course $course, Lesson $lesson)
    {
        $this->commentService->store(
            $lesson,
            $request->user()->id,
            $request->validated('body'),
        );

        // Return back jika lewat Inertia normal
        return back();
    }
}
