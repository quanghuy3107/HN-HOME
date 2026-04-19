<?php

namespace Src\Domain\Common\Interfaces;

use Illuminate\Http\UploadedFile;

interface FileStorageServiceInterface
{
    /**
     * Upload a file and return the path.
     */
    public function upload(UploadedFile $file, string $folder): string;

    /**
     * Delete a file by path.
     */
    public function delete(string $path): bool;
}
