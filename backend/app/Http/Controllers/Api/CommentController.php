<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Services\TaskEventPublisher;
use App\Support\JwtToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Request $request, Task $task, JwtToken $tokens): JsonResponse
    {
        if (!$tokens->userFromRequest($request)) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        return response()->json([
            'data' => $task->comments()->with('user:id,name,email')->oldest()->get(),
        ]);
    }

    public function store(Request $request, Task $task, JwtToken $tokens, TaskEventPublisher $events): JsonResponse
    {
        $user = $tokens->userFromRequest($request);
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $payload = $request->validate([
            'comment' => ['required', 'string', 'max:4000'],
        ]);

        $comment = $task->comments()->create([
            'user_id' => $user->id,
            'comment' => $payload['comment'],
        ]);
        $events->publish('comment.created', ['task_id' => $task->id, 'comment_id' => $comment->id]);

        return response()->json(['message' => 'Comment created', 'data' => $comment], 201);
    }
}
