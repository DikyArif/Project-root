<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Jobs\SendTaskAssignedEmail;
use App\Models\Task;
use App\Services\TaskEventPublisher;
use App\Support\JwtToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request, JwtToken $tokens): JsonResponse
    {
        if (!$tokens->userFromRequest($request)) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $sortBy = in_array($request->query('sort_by'), ['created_at', 'due_date', 'priority', 'status', 'title'], true)
            ? $request->query('sort_by')
            : 'created_at';
        $sortDirection = $request->query('sort_direction') === 'asc' ? 'asc' : 'desc';

        $tasks = Task::query()
            ->with(['assignedUser:id,name,email', 'creator:id,name,email'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->query('status')))
            ->when($request->filled('priority'), fn ($query) => $query->where('priority', $request->query('priority')))
            ->when($request->filled('assigned_user_id'), fn ($query) => $query->where('assigned_user_id', $request->query('assigned_user_id')))
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = '%' . $request->query('search') . '%';
                $query->where(fn ($inner) => $inner->where('title', 'like', $search)->orWhere('description', 'like', $search));
            })
            ->orderBy($sortBy, $sortDirection)
            ->paginate((int) $request->query('per_page', 10));

        return response()->json($tasks);
    }

    public function store(StoreTaskRequest $request, JwtToken $tokens, TaskEventPublisher $events): JsonResponse
    {
        $user = $tokens->userFromRequest($request);
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $task = Task::create($request->validated() + ['created_by' => $user->id]);

        if ($task->assigned_user_id) {
            SendTaskAssignedEmail::dispatch($task->id, $task->assigned_user_id);
        }

        $events->publish('task.created', ['task_id' => $task->id]);

        return response()->json(['message' => 'Task created', 'data' => $task], 201);
    }

    public function update(UpdateTaskRequest $request, Task $task, JwtToken $tokens, TaskEventPublisher $events): JsonResponse
    {
        if (!$tokens->userFromRequest($request)) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $task->update($request->validated());
        $events->publish('task.updated', ['task_id' => $task->id]);

        return response()->json(['message' => 'Task updated', 'data' => $task->fresh(['assignedUser', 'creator'])]);
    }

    public function destroy(Request $request, Task $task, JwtToken $tokens, TaskEventPublisher $events): JsonResponse
    {
        if (!$tokens->userFromRequest($request)) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $events->publish('task.deleted', ['task_id' => $task->id]);
        $task->delete();

        return response()->json(['message' => 'Task deleted']);
    }
}
