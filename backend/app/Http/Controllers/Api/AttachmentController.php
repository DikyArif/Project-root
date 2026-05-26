<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessAttachmentPreview;
use App\Jobs\ScanAttachmentFile;
use App\Models\Task;
use App\Models\TaskAttachment;
use App\Services\AttachmentStorage;
use App\Services\TaskEventPublisher;
use App\Support\JwtToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttachmentController extends Controller
{
    public function store(Request $request, Task $task, JwtToken $tokens, AttachmentStorage $storage, TaskEventPublisher $events): JsonResponse
    {
        if (!$tokens->userFromRequest($request)) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $request->validate([
            'attachment' => ['required', 'file', 'max:51200', 'mimetypes:image/jpeg,image/png,image/webp,application/pdf,text/plain,application/vnd.openxmlformats-officedocument.wordprocessingml.document,video/mp4,video/webm'],
        ]);

        $attachment = $storage->store($task, $request->file('attachment'));
        ScanAttachmentFile::dispatch($attachment->id);
        ProcessAttachmentPreview::dispatch($attachment->id);
        $events->publish('attachment.created', ['task_id' => $task->id, 'attachment_id' => $attachment->id]);

        return response()->json(['message' => 'Attachment uploaded', 'data' => $attachment], 201);
    }

    public function download(Request $request, TaskAttachment $attachment, JwtToken $tokens): StreamedResponse|JsonResponse
    {
        if (!$tokens->userFromRequest($request)) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        if (!Storage::disk('local')->exists($attachment->file_path)) {
            return response()->json(['message' => 'Attachment not found'], 404);
        }

        return Storage::disk('local')->download($attachment->file_path, $attachment->file_name);
    }

    public function destroy(Request $request, TaskAttachment $attachment, JwtToken $tokens, TaskEventPublisher $events): JsonResponse
    {
        if (!$tokens->userFromRequest($request)) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        Storage::disk('local')->delete([$attachment->file_path, $attachment->thumbnail_path]);
        $attachment->delete();
        $events->publish('attachment.deleted', ['attachment_id' => $attachment->id]);

        return response()->json(['message' => 'Attachment deleted']);
    }
}
