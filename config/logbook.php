<?php

return [
    'attachments_disk' => env('LOGBOOK_ATTACHMENTS_DISK', 'public'),
    'attachments_root' => 'logbooks',
    'max_attachment_size_mb' => 20,
    'max_attachment_size_kb' => 20 * 1024,
    'allowed_mimes' => ['jpg', 'jpeg', 'png', 'webp'],
];
