<?php

namespace Src\Application\Property\Services;

use Src\Domain\Property\Entities\Property;
use Src\Domain\Property\Repositories\PropertyRepositoryInterface;
use Src\Application\Property\DTOs\CreatePropertyDTO;

class CreatePropertyService
{
    public function __construct(
        private PropertyRepositoryInterface $repository,
        private \Src\Domain\Common\Interfaces\FileStorageServiceInterface $fileStorageService
    ) {}

    public function execute(CreatePropertyDTO $dto): Property
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($dto) {
            $property = new Property(
                id: null,
                landlordId: $dto->landlordId,
                title: $dto->title,
                description: $dto->description,
                price: $dto->price,
                address: $dto->address,
                type: $dto->type,
                status: 'pending'
            );

            // Xử lý lưu ảnh
            if (!empty($dto->images)) {
                foreach ($dto->images as $index => $imageFile) {
                    $path = $this->fileStorageService->upload($imageFile, 'uploads/properties');
                    
                    $property->addImage(new \Src\Domain\Property\Entities\PropertyImage(
                        id: null,
                        propertyId: 0, // Sẽ được gán khi save
                        path: $path,
                        isPrimary: $index === 0 // Ảnh đầu tiên mặc định là chính
                    ));
                }
            }

            return $this->repository->save($property);
        });
    }
}
