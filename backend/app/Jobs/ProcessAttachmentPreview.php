<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ProcessAttachmentPreview implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $attachmentId)
    {
    }

    public function handle(): void
    {
        Log::info('Simulated attachment preview processing finished.', [
            'attachment_id' => $this->attachmentId,
        ]);
    }
}
