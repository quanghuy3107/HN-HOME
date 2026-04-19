<?php

namespace Src\Infrastructure\Persistence\Repositories;

use Src\Domain\Property\Entities\Property;
use Src\Domain\Property\Entities\PropertyImage;
use Src\Domain\Property\Repositories\PropertyRepositoryInterface;
use Src\Application\Property\DTOs\SearchPropertyDTO;
use Src\Infrastructure\Persistence\Eloquent\Models\PropertyModel;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * EloquentPropertyRepository – Hiện thực PropertyRepositoryInterface bằng Eloquent ORM.
 */
class EloquentPropertyRepository implements PropertyRepositoryInterface
{
    public function findById(int $id): ?Property
    {
        $model = PropertyModel::with(['images', 'landlord'])->find($id);

        if (!$model) {
            return null;
        }

        return $this->toEntity($model);
    }

    public function save(Property $property): Property
    {
        $model = PropertyModel::updateOrCreate(
            ['id' => $property->getId()],
            [
                'landlord_id' => $property->getLandlordId(),
                'title'       => $property->getTitle(),
                'description' => $property->getDescription(),
                'price'       => $property->getPrice(),
                'address'     => $property->getAddress(),
                'type'        => $property->getType(),
                'status'      => $property->getStatus(),
            ]
        );

        // Lưu ảnh nếu có
        foreach ($property->getImages() as $image) {
            $model->images()->create([
                'path'       => $image->getPath(),
                'is_primary' => $image->isPrimary(),
            ]);
        }

        $model->load(['images', 'landlord']);
        return $this->toEntity($model);
    }

    public function delete(int $id): bool
    {
        return (bool) PropertyModel::destroy($id);
    }

    public function findWithFilters(SearchPropertyDTO $dto): LengthAwarePaginator
    {
        return PropertyModel::with(['images'])
            ->available()
            ->search($dto->keyword)
            ->byAddress($dto->address)
            ->byPriceRange($dto->minPrice, $dto->maxPrice)
            ->latest()
            ->paginate($dto->perPage);
    }

    /**
     * Lấy tất cả tin đăng đã duyệt của một người bán cụ thể.
     *
     * @return Property[]
     */
    public function findBySellerId(int $sellerId): array
    {
        return PropertyModel::with(['images'])
            ->where('landlord_id', $sellerId)
            ->where('moderation_status', 'approved')
            ->latest()
            ->get()
            ->map(fn(PropertyModel $model) => $this->toEntity($model))
            ->toArray();
    }

    /**
     * Chuyển đổi Eloquent Model → Domain Entity.
     */
    private function toEntity(PropertyModel $model): Property
    {
        $images = collect($model->images ?? [])->map(fn($img) => new PropertyImage(
            id:         $img->id,
            propertyId: $img->property_id,
            path:       $img->path,
            isPrimary:  (bool) $img->is_primary,
        ))->toArray();

        $landlord = null;
        if ($model->relationLoaded('landlord') && $model->landlord) {
            $landlord = [
                'id'           => $model->landlord->id,
                'name'         => $model->landlord->name,
                'email'        => $model->landlord->email,
                'phone_number' => $model->landlord->phone_number,
            ];
        }

        $property = new Property(
            id:          $model->id,
            landlordId:  $model->landlord_id,
            title:       $model->title,
            description: $model->description,
            price:       (float) $model->price,
            address:     $model->address,
            type:        $model->type,
            status:      $model->status,
            images:      $images,
            landlord:    $landlord,
        );

        return $property;
    }
}
