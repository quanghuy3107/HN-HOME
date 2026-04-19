<?php

namespace Src\Interfaces\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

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
        ];
    }
}
