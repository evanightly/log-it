<?php

namespace App\Jobs;

use App\Models\Logbook;
use App\Services\Logbook\LogbookDrivePublisher;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class PublishLogbookToDrive implements ShouldQueue {
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(public int $logbookId) {}

    public function handle(LogbookDrivePublisher $publisher): void {
        if (!$publisher->isEnabled()) {
            return;
        }

        $logbook = Logbook::query()
            ->with([
                'technician',
                'work_location',
                'shift',
                'work_details',
                'evidences',
                'digital_photos',
                'media_social_photos',
            ])
            ->find($this->logbookId);

        if (!$logbook) {
            return;
        }

        try {
            $publisher->publish($logbook);
        } catch (Throwable $exception) {
            Log::error('Failed to publish logbook to Google Drive.', [
                'logbook_id' => $this->logbookId,
                'message' => $exception->getMessage(),
            ]);

            throw $exception;
        }
    }
}
