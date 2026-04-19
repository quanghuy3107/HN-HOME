<?php

namespace Src\Interfaces\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class PropertyResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'          => $this->getId(),
            'landlord_id' => $this->getLandlordId(),
            'title'       => $this->getTitle(),
            'description' => $this->getDescription(),
            'price'       => $this->getPrice(),
            'address'     => $this->getAddress(),
            'type'        => $this->getType(),
            'status'      => $this->getStatus(),
            'images'      => collect($this->getImages())->map(fn($image) => [
                'id'         => $image->getId(),
                'path'       => $image->getPath(),
                'url'        => Storage::disk('public')->url($image->getPath()),
                'is_primary' => $image->isPrimary(),
            ])->toArray(),
        ];
    }
}
