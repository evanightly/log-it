<?php

namespace App\Services\Logbook;

use App\Models\Logbook;
use App\Models\LogbookDigitalPhoto;
use App\Models\LogbookEvidence;
use App\Models\LogbookMediaSocialPhoto;
use App\Services\GoogleDrive\DriveClient;
use Google\Service\Drive\DriveFile;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;

class LogbookDrivePublisher {
    public function __construct(
        private readonly DriveClient $driveClient,
        private readonly LogbookWordExporter $wordExporter,
    ) {}

    public function isEnabled(): bool {
        return $this->driveClient->isEnabled();
    }

    public function publish(Logbook $logbook): void {
        if (!$this->isEnabled()) {
            return;
        }

        $logbook->loadMissing([
            'technician',
            'work_location',
            'shift',
            'work_details',
            'evidences',
            'digital_photos',
            'media_social_photos',
        ]);

        $rootFolder = $this->driveClient->ensureRootFolder();
        $folderName = $this->buildFolderName($logbook);
        $logFolder = $this->driveClient->createUniqueChildFolder($rootFolder->getId(), $folderName, true);

        $groupFolders = [
            'evidences' => $this->driveClient->ensureChildFolder($logFolder->getId(), 'Foto Bukti'),
            'digital' => $this->driveClient->ensureChildFolder($logFolder->getId(), 'Foto Digital'),
            'social' => $this->driveClient->ensureChildFolder($logFolder->getId(), 'Foto Sosial Media'),
        ];

        $documentPath = $this->wordExporter->build($logbook);

        try {
            $documentName = sprintf('Logbook_%s.docx', optional($logbook->date)->format('Y-m-d') ?: $logbook->getKey());
            $this->driveClient->uploadFile(
                $logFolder->getId(),
                $documentName,
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                $documentPath,
            );
        } finally {
            if (is_file($documentPath)) {
                @unlink($documentPath);
            }
        }

        $this->uploadAttachments($logbook->evidences, $groupFolders['evidences']);
        $this->uploadAttachments($logbook->digital_photos, $groupFolders['digital']);
        $this->uploadAttachments($logbook->media_social_photos, $groupFolders['social']);

        $logbook->forceFill([
            'drive_folder_id' => $logFolder->getId(),
            'drive_folder_url' => $logFolder->getWebViewLink(),
            'drive_published_at' => now(),
        ])->save();
    }

    private function buildFolderName(Logbook $logbook): string {
        $date = optional($logbook->date)->format('Y-m-d') ?: now()->format('Y-m-d');
        $location = $logbook->work_location?->name ?: 'Lokasi';
        $technician = $logbook->technician?->name ?: 'Teknisi';

        $segments = [
            $date,
            $this->driveClient->sanitiseFolderSegment($location),
            $this->driveClient->sanitiseFolderSegment($technician),
        ];

        return implode('_', $segments);
    }

    /**
     * @param  iterable<int, LogbookEvidence|LogbookDigitalPhoto|LogbookMediaSocialPhoto>  $attachments
     */
    private function uploadAttachments(iterable $attachments, DriveFile $parentFolder): void {
        $disk = config('logbook.attachments_disk', 'public');
        /** @var FilesystemAdapter $storage */
        $storage = Storage::disk($disk);

        foreach ($attachments as $attachment) {
            if (!isset($attachment->filepath)) {
                continue;
            }

            if (!$storage->exists($attachment->filepath)) {
                continue;
            }

            [$filePath, $isTemporary] = $this->resolveAttachmentPath($attachment->filepath, $storage);

            if (!$filePath) {
                continue;
            }

            try {
                $this->driveClient->uploadFile(
                    $parentFolder->getId(),
                    basename($attachment->filepath),
                    $storage->mimeType($attachment->filepath) ?? 'application/octet-stream',
                    $filePath,
                );
            } finally {
                if ($isTemporary && $filePath && is_file($filePath)) {
                    @unlink($filePath);
                }
            }
        }
    }

    /**
     * @return array{0: ?string, 1: bool}
     */
    private function resolveAttachmentPath(string $relativePath, FilesystemAdapter $storage): array {
        if (method_exists($storage, 'path')) {
            $path = $storage->path($relativePath);

            if ($path && is_file($path)) {
                return [$path, false];
            }
        }

        $contents = $storage->get($relativePath);

        if ($contents === false) {
            return [null, false];
        }

        $temporary = tempnam(sys_get_temp_dir(), 'logbook_upload_');

        if ($temporary === false) {
            return [null, false];
        }

        file_put_contents($temporary, $contents);

        return [$temporary, true];
    }
}
