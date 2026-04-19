<?php

namespace Src\Interfaces\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class PropertyListResource extends JsonResource
{
    public function toArray($request): array
    {
        // Tìm ảnh chính, nếu không có lấy ảnh đầu tiên
        $primaryImage = collect($this->getImages())->first(fn($img) => $img->isPrimary()) 
                      ?? collect($this->getImages())->first();

        return [
            'id'    => $this->getId(),
            'title' => $this->getTitle(),
            'price' => $this->getPrice(),
            'image' => $primaryImage ? Storage::disk('public')->url($primaryImage->getPath()) : null,
            'type'  => $this->getType(),
        ];
    }
}
