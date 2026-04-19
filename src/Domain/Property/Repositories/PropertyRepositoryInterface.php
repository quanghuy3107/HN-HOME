<?php

namespace Src\Domain\Property\Repositories;

use Src\Domain\Property\Entities\Property;

interface PropertyRepositoryInterface
{
    public function save(Property $property): Property;
    public function findById(int $id): ?Property;
    public function delete(int $id): bool;
}
