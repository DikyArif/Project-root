<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TaskEvent;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EventController extends Controller
{
    public function stream(Request $request): StreamedResponse
    {
        return response()->stream(function () use ($request) {
            $lastSeenId = (int) $request->query('last_id', 0);
            $startedAt = time();

            while (time() - $startedAt < 25) {
                $events = TaskEvent::query()
                    ->where('id', '>', $lastSeenId)
                    ->oldest('id')
                    ->limit(20)
                    ->get();

                foreach ($events as $event) {
                    $lastSeenId = $event->id;
                    echo "id: {$event->id}\n";
                    echo "event: {$event->event_name}\n";
                    echo 'data: ' . json_encode($event->payload) . "\n\n";
                }

                @ob_flush();
                flush();
                sleep(2);
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'X-Accel-Buffering' => 'no',
        ]);
    }
}
