<?php

namespace Application\Property\DTOs;

class PropertyDTO
{
    public function __construct(
        public readonly int $ownerId,
        public readonly string $title,
        public readonly string $description,
        public readonly float $price,
        public readonly string $currency = 'VND'
    ) {}

    public static function fromRequest(array $data, int $userId): self
    {
        return new self(
            ownerId: $userId,
            title: $data['title'],
            description: $data['description'],
            price: (float) $data['price'],
            currency: $data['currency'] ?? 'VND'
        );
    }
}
