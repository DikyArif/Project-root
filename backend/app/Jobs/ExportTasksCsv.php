<?php

namespace App\Jobs;

use App\Models\Task;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class ExportTasksCsv implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        $handle = fopen('php://temp', 'w+');
        fputcsv($handle, ['id', 'title', 'status', 'priority', 'due_date']);

        Task::query()->orderByDesc('created_at')->chunk(100, function ($tasks) use ($handle) {
            foreach ($tasks as $task) {
                fputcsv($handle, [$task->id, $task->title, $task->status, $task->priority, $task->due_date?->format('Y-m-d')]);
            }
        });

        rewind($handle);
        Storage::disk('local')->put('exports/tasks-' . now()->format('Ymd-His') . '.csv', stream_get_contents($handle));
        fclose($handle);
    }
}
