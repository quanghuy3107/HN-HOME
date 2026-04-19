<?php

namespace Src\Application\Property\Services;

use Src\Domain\Property\Repositories\PropertyRepositoryInterface;
use Src\Application\Property\DTOs\SearchPropertyDTO;
use Illuminate\Pagination\LengthAwarePaginator;

class SearchPropertyService
{
    public function __construct(
        private PropertyRepositoryInterface $repository
    ) {}

    /**
     * Thực hiện tìm kiếm phòng trọ dựa trên DTO.
     */
    public function execute(SearchPropertyDTO $dto): LengthAwarePaginator
    {
        return $this->repository->findWithFilters($dto);
    }
}
