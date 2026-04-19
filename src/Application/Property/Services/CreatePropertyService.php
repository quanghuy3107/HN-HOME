<?php

namespace Src\Application\Property\Services;

use Src\Domain\Property\Entities\Property;
use Src\Domain\Property\Repositories\PropertyRepositoryInterface;
use Src\Application\Property\DTOs\CreatePropertyDTO;
use Src\Domain\Property\Entities\PropertyImage;
use Src\Domain\Common\Interfaces\FileStorageServiceInterface;
use Illuminate\Support\Facades\DB;

class CreatePropertyService
{
    public function __construct(
        private PropertyRepositoryInterface $repository,
        private FileStorageServiceInterface $fileStorageService
    ) {}

    /**
     * Thực thi việc tạo mới một Property kèm theo các hình ảnh.
     */
    public function execute(CreatePropertyDTO $dto): Property
    {
        return DB::transaction(function () use ($dto) {
            // 1. Khởi tạo Entity Property từ DTO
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

            // 2. Xử lý lưu trữ file vật lý và tạo Entity PropertyImage
            if (!empty($dto->images)) {
                foreach ($dto->images as $index => $imageFile) {
                    // Lưu file vào thư mục upload/properties trên disk public
                    $path = $this->fileStorageService->upload($imageFile, 'uploads/properties');
                    
                    // Tạo Entity Image và đưa vào tập hợp của Property
                    $property->addImage(new PropertyImage(
                        id: null,
                        propertyId: 0, // Sẽ được cập nhật sau khi Property được lưu
                        path: $path,
                        isPrimary: $index === 0 // Mặc định ảnh đầu tiên là ảnh chính
                    ));
                }
            }

            // 3. Lưu toàn bộ dữ liệu (Property & Images) xuống Persistence Layer thông qua Repository
            return $this->repository->save($property);
        });
    }
}
