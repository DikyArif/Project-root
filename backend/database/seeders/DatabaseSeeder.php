<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = collect([
            ['name' => 'Alya Pratama', 'email' => 'admin@example.com', 'role' => 'admin'],
            ['name' => 'Bima Santoso', 'email' => 'bima@example.com', 'role' => 'manager'],
            ['name' => 'Citra Lestari', 'email' => 'citra@example.com', 'role' => 'member'],
            ['name' => 'Dimas Nugroho', 'email' => 'dimas@example.com', 'role' => 'member'],
            ['name' => 'Eka Maharani', 'email' => 'eka@example.com', 'role' => 'member'],
        ])->map(fn (array $user) => User::updateOrCreate(
            ['email' => $user['email']],
            $user + ['password' => Hash::make('password')]
        ));

        $taskRows = [
            ['Prepare onboarding checklist', 'Collect first-week materials for new hires.', 'todo', 'high', 3, 1, '2026-06-03'],
            ['Review invoice export', 'Validate CSV columns and finance totals.', 'in_progress', 'medium', 2, 1, '2026-06-05'],
            ['Update dashboard empty state', 'Make filters clearer when no rows match.', 'review', 'low', 4, 2, '2026-06-07'],
            ['Audit upload validation', 'Confirm MIME, size, and extension checks.', 'todo', 'urgent', 5, 2, '2026-06-01'],
            ['Write sprint notes', 'Summarize decisions from planning.', 'done', 'low', 3, 1, '2026-05-28'],
            ['Create thumbnail worker', 'Move image thumbnails to queue processing.', 'in_progress', 'high', 4, 1, '2026-06-04'],
            ['Add task search', 'Search by title and description.', 'todo', 'medium', 5, 2, '2026-06-08'],
            ['Prepare release checklist', 'Include backup and smoke test steps.', 'todo', 'high', 2, 1, '2026-06-10'],
            ['Clean archived uploads', 'Draft retention policy for deleted files.', 'review', 'medium', 3, 2, '2026-06-11'],
            ['Improve mobile filters', 'Keep filters usable on small screens.', 'todo', 'medium', 4, 1, '2026-06-12'],
            ['Document queue commands', 'Add worker examples and job types.', 'done', 'low', 5, 1, '2026-05-30'],
            ['Implement report export', 'Generate task CSV from current filters.', 'todo', 'high', 2, 1, '2026-06-14'],
            ['Add comment stream', 'Push new comments through realtime events.', 'in_progress', 'medium', 3, 2, '2026-06-15'],
            ['Video preview spike', 'Check MP4 and WebM browser preview.', 'todo', 'low', 4, 1, '2026-06-18'],
            ['Optimize task list query', 'Review indexes and pagination plan.', 'review', 'urgent', 5, 2, '2026-06-02'],
        ];

        foreach ($taskRows as $row) {
            [$title, $description, $status, $priority, $assignedUserId, $creatorId, $dueDate] = $row;
            Task::updateOrCreate(
                ['title' => $title],
                compact('description', 'status', 'priority') + [
                    'assigned_user_id' => $assignedUserId,
                    'created_by' => $creatorId,
                    'due_date' => $dueDate,
                ]
            );
        }

        $comments = [
            [1, 2, 'Please include account setup and first login checks.'],
            [1, 3, 'I added the HR documents to the shared folder.'],
            [2, 1, 'Finance wants the due date column included.'],
            [3, 4, 'The empty state copy is ready for review.'],
            [4, 5, 'I will test large files after MIME checks are merged.'],
            [6, 4, 'Thumbnail generation should run after virus scanning.'],
            [8, 2, 'Backup verification is the most important release step.'],
            [9, 3, 'Retention policy draft is in progress.'],
            [13, 1, 'Realtime comments can reuse the task event stream.'],
            [15, 5, 'The combined status and priority index should help here.'],
        ];

        foreach ($comments as [$taskId, $userId, $comment]) {
            Task::find($taskId)?->comments()->firstOrCreate([
                'user_id' => $userId,
                'comment' => $comment,
            ]);
        }
    }
}
