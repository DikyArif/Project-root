<?php

namespace App\Jobs;

use App\Models\TaskAttachment;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ScanAttachmentFile implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $attachmentId)
    {
    }

    public function handle(): void
    {
        TaskAttachment::whereKey($this->attachmentId)->update(['scan_status' => 'clean']);
    }
}
