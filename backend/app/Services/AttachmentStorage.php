<?php

namespace App\Services;

use App\Models\Task;
use App\Models\TaskAttachment;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AttachmentStorage
{
    public function store(Task $task, UploadedFile $uploadedFile): TaskAttachment
    {
        $originalName = $uploadedFile->getClientOriginalName();
        $version = $this->nextVersion($task, $originalName);
        $extension = $uploadedFile->getClientOriginalExtension();
        $storedName = Str::uuid() . "-v{$version}.{$extension}";
        $filePath = $uploadedFile->storeAs("attachments/tasks/{$task->id}", $storedName, 'local');

        return $task->attachments()->create([
            'file_name' => $originalName,
            'file_path' => $filePath,
            'file_size' => $uploadedFile->getSize(),
            'mime_type' => $uploadedFile->getMimeType() ?: 'application/octet-stream',
            'version' => $version,
            'thumbnail_path' => $this->createThumbnailIfPossible($filePath, $uploadedFile->getMimeType()),
        ]);
    }

    private function nextVersion(Task $task, string $originalName): int
    {
        return (int) $task->attachments()
            ->where('file_name', $originalName)
            ->max('version') + 1;
    }

    private function createThumbnailIfPossible(string $filePath, ?string $mimeType): ?string
    {
        if (!extension_loaded('gd') || !$mimeType || !str_starts_with($mimeType, 'image/')) {
            return null;
        }

        $absolutePath = Storage::disk('local')->path($filePath);
        [$width, $height, $type] = getimagesize($absolutePath) ?: [0, 0, 0];
        if (!$width || !$height) {
            return null;
        }

        $sourceImage = match ($type) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($absolutePath),
            IMAGETYPE_PNG => imagecreatefrompng($absolutePath),
            IMAGETYPE_WEBP => imagecreatefromwebp($absolutePath),
            default => false,
        };
        if (!$sourceImage) {
            return null;
        }

        $thumbnailWidth = 320;
        $thumbnailHeight = max(1, (int) round($height * ($thumbnailWidth / $width)));
        $thumbnailImage = imagecreatetruecolor($thumbnailWidth, $thumbnailHeight);
        imagecopyresampled($thumbnailImage, $sourceImage, 0, 0, 0, 0, $thumbnailWidth, $thumbnailHeight, $width, $height);

        $thumbnailPath = preg_replace('/\.[^.]+$/', '-thumb.jpg', $filePath);
        imagejpeg($thumbnailImage, Storage::disk('local')->path($thumbnailPath), 82);
        imagedestroy($sourceImage);
        imagedestroy($thumbnailImage);

        return $thumbnailPath;
    }
}
