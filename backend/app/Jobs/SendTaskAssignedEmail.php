<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendTaskAssignedEmail implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $taskId,
        public int $userId,
    ) {
    }

    public function handle(): void
    {
        Log::info('Simulated task assignment email sent.', [
            'task_id' => $this->taskId,
            'user_id' => $this->userId,
        ]);
    }
}
