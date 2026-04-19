<?php

namespace Src\Infrastructure\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Src\Domain\Common\Interfaces\FileStorageServiceInterface;

class FileStorageService implements FileStorageServiceInterface
{
    /**
     * Upload file lên disk public và trả về đường dẫn.
     */
    public function upload(UploadedFile $file, string $folder): string
    {
        // Lưu vào public disk (storage/app/public/...)
        // Mặc định path sẽ là folder/filename
        $path = $file->store($folder, 'public');
        
        // Trả về path tương đối so với storage/app/public
        return $path;
    }

    /**
     * Xóa file khỏi disk public.
     */
    public function delete(string $path): bool
    {
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }
        return false;
    }
}
