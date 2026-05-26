<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use App\Support\JwtToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AttachmentUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_upload_attachment(): void
    {
        Storage::fake('local');

        $user = User::factory()->create(['role' => 'member']);
        $task = Task::create([
            'title' => 'Upload test',
            'status' => 'todo',
            'priority' => 'medium',
            'created_by' => $user->id,
        ]);
        $token = app(JwtToken::class)->issue($user);

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->post("/api/tasks/{$task->id}/attachments", [
                'attachment' => UploadedFile::fake()->create('notes.pdf', 40, 'application/pdf'),
            ]);

        $response->assertCreated();
        $this->assertDatabaseHas('task_attachments', [
            'task_id' => $task->id,
            'file_name' => 'notes.pdf',
        ]);
    }
}
