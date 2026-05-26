<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use App\Support\JwtToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_a_task(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $token = app(JwtToken::class)->issue($user);

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/tasks', [
                'title' => 'Prepare technical assessment',
                'description' => 'Finish the Laravel API surface.',
                'status' => 'todo',
                'priority' => 'high',
                'assigned_user_id' => $user->id,
                'due_date' => '2026-06-01',
            ]);

        $response->assertCreated();
        $this->assertDatabaseHas('tasks', [
            'title' => 'Prepare technical assessment',
            'created_by' => $user->id,
        ]);
    }

    public function test_task_title_is_required(): void
    {
        $user = User::factory()->create(['role' => 'member']);
        $token = app(JwtToken::class)->issue($user);

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/tasks', ['priority' => 'high']);

        $response->assertUnprocessable();
    }

    public function test_user_can_filter_tasks_by_status(): void
    {
        $user = User::factory()->create(['role' => 'manager']);
        $token = app(JwtToken::class)->issue($user);

        Task::create([
            'title' => 'Finished item',
            'status' => 'done',
            'priority' => 'low',
            'created_by' => $user->id,
        ]);
        Task::create([
            'title' => 'Open item',
            'status' => 'todo',
            'priority' => 'medium',
            'created_by' => $user->id,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/tasks?status=done');

        $response->assertOk()->assertJsonPath('data.0.title', 'Finished item');
    }
}
