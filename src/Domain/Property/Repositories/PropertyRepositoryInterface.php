<?php

namespace Src\Domain\Property\Repositories;

use Src\Domain\Property\Entities\Property;

interface PropertyRepositoryInterface
{
    public function save(Property $property): Property;
    public function findById(int $id): ?Property;
    public function delete(int $id): bool;
    public function findWithFilters(\Src\Application\Property\DTOs\SearchPropertyDTO $dto): \Illuminate\Pagination\LengthAwarePaginator;

    /**
     * Lấy tất cả tin đăng của một người bán cụ thể (đã được duyệt).
     *
     * @return Property[]
     */
    public function findBySellerId(int $sellerId): array;
}
