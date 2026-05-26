<?php

namespace App\Services;

use App\Models\TaskEvent;

class TaskEventPublisher
{
    public function publish(string $eventName, array $payload): void
    {
        TaskEvent::create([
            'event_name' => $eventName,
            'payload' => $payload,
        ]);
    }
}
