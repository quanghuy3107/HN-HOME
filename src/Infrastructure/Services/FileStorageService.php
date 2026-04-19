<?php

namespace Src\Infrastructure\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Src\Domain\Common\Interfaces\FileStorageServiceInterface;

class FileStorageService implements FileStorageServiceInterface
{
    public function upload(UploadedFile $file, string $folder): string
    {
        // Lưu vào public disk (storage/app/public/...)
        $path = $file->store($folder, 'public');
        
        // Trả về URL hoặc path tương đối để lưu DB
        return $path;
    }

    public function delete(string $path): bool
    {
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }
        return false;
    }
}
