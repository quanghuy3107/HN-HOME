<?php

namespace Application\Property\Actions;

use Application\Property\DTOs\PropertyDTO;
use Domain\Property\Entities\Property;
use Domain\Property\ValueObjects\Price;
use Domain\Property\Repositories\PropertyRepositoryInterface;

class RegisterPropertyAction
{
    private PropertyRepositoryInterface $repository;

    public function __construct(PropertyRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(PropertyDTO $dto): Property
    {
        // 1. Create Domain Entity using Value Objects
        $price = new Price($dto->price, $dto->currency);
        
        $property = Property::create(
            $dto->ownerId,
            $dto->title,
            $dto->description,
            $price
        );

        // 2. Persist using Repository
        return $this->repository->save($property);
    }
}
