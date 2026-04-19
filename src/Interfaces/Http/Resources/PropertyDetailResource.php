<?php

namespace Src\Interfaces\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class PropertyDetailResource extends JsonResource
{
    public function toArray($request): array
    {
        $landlord = $this->getLandlord();

        return [
            'id'          => $this->getId(),
            'title'       => $this->getTitle(),
            'description' => $this->getDescription(),
            'price'       => $this->getPrice(),
            'address'     => $this->getAddress(),
            'type'        => $this->getType(),
            'status'      => $this->getStatus(),
            'images'      => collect($this->getImages())->map(fn($image) => [
                'id'         => $image->getId(),
                'url'        => Storage::disk('public')->url($image->getPath()),
                'is_primary' => $image->isPrimary(),
            ])->toArray(),
            'owner' => [
                'name'         => $landlord['name'] ?? null,
                'email'        => $landlord['email'] ?? null,
                'phone_number' => $landlord['phone_number'] ?? null,
                'other_listings' => collect($landlord['other_properties'] ?? [])->map(fn($p) => [
                    'id'    => $p['id'],
                    'title' => $p['title'],
                    'price' => $p['price'],
                    'image' => $p['image'] ? Storage::disk('public')->url($p['image']) : null,
                ])->toArray(),
            ]
        ];
    }
}
