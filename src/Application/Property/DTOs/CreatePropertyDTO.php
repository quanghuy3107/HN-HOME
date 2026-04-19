<?php

namespace Src\Application\Property\DTOs;

class CreatePropertyDTO
{
    public function __construct(
        public readonly int $landlordId,
        public readonly string $title,
        public readonly string $description,
        public readonly float $price,
        public readonly string $address,
        public readonly string $type,
        public readonly array $images = []
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            landlordId: $data['landlord_id'],
            title: $data['title'],
            description: $data['description'],
            price: $data['price'],
            address: $data['address'],
            type: $data['type'],
            images: $data['images'] ?? []
        );
    }
}
