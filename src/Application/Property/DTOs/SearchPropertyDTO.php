<?php

namespace Src\Application\Property\DTOs;

class SearchPropertyDTO
{
    public function __construct(
        public readonly ?string $keyword = null,
        public readonly ?string $address = null,
        public readonly ?float $minPrice = null,
        public readonly ?float $maxPrice = null,
        public readonly int $perPage = 50
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            keyword: $data['keyword'] ?? null,
            address: $data['address'] ?? null,
            minPrice: isset($data['min_price']) ? (float) $data['min_price'] : null,
            maxPrice: isset($data['max_price']) ? (float) $data['max_price'] : null,
            perPage: isset($data['per_page']) ? (int) $data['per_page'] : 50
        );
    }
}
