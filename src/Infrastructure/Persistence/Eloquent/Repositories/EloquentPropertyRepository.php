<?php

namespace Src\Infrastructure\Persistence\Eloquent\Repositories;

use Src\Domain\Property\Entities\Property;
use Src\Domain\Property\Repositories\PropertyRepositoryInterface;
use Src\Infrastructure\Persistence\Eloquent\Models\PropertyModel;

class EloquentPropertyRepository implements PropertyRepositoryInterface
{
    public function save(Property $property): Property
    {
        $model = PropertyModel::updateOrCreate(
            ['id' => $property->getId()],
            $property->toArray()
        );

        // Sync images
        if (!empty($property->getImages())) {
            foreach ($property->getImages() as $image) {
                $model->images()->updateOrCreate(
                    ['path' => $image->getPath()],
                    ['is_primary' => $image->isPrimary()]
                );
            }
        }

        return $this->mapToEntity($model);
    }

    public function findById(int $id): ?Property
    {
        $model = PropertyModel::with(['images', 'landlord'])->find($id);

        if (!$model) {
            return null;
        }

        $property = $this->mapToEntity($model);
        
        // Thêm thông tin các tin đăng khác của chủ nhà (chỉ tin còn trống)
        if ($model->landlord) {
            $otherProperties = PropertyModel::where('landlord_id', $model->landlord_id)
                ->where('id', '!=', $model->id)
                ->available()
                ->latest()
                ->take(5)
                ->get();
            
            $landlordData = [
                'name' => $model->landlord->name,
                'email' => $model->landlord->email,
                'phone_number' => $model->landlord->phone_number,
                'other_properties' => $otherProperties->map(fn($p) => [
                    'id' => $p->id,
                    'title' => $p->title,
                    'price' => $p->price,
                    'image' => $p->images()->where('is_primary', true)->first()?->path ?? ($p->images()->first()?->path ?? null)
                ])->toArray()
            ];
            $property->setLandlord($landlordData);
        }

        return $property;
    }

    public function findWithFilters(\Src\Application\Property\DTOs\SearchPropertyDTO $dto): \Illuminate\Pagination\LengthAwarePaginator
    {
        $query = PropertyModel::with(['images'])
            ->available()
            ->search($dto->keyword)
            ->byAddress($dto->address)
            ->byPriceRange($dto->minPrice, $dto->maxPrice)
            ->latest();

        $paginator = $query->paginate($dto->perPage);

        // Map results to entities
        $paginator->getCollection()->transform(function ($model) {
            return $this->mapToEntity($model);
        });

        return $paginator;
    }

    public function delete(int $id): bool
    {
        return (bool) PropertyModel::destroy($id);
    }

    private function mapToEntity(PropertyModel $model): Property
    {
        return new Property(
            id: $model->id,
            landlordId: $model->landlord_id,
            title: $model->title,
            description: $model->description,
            price: (float) $model->price,
            address: $model->address,
            type: $model->type,
            status: $model->status,
            images: $model->images->map(fn($img) => new \Src\Domain\Property\Entities\PropertyImage(
                $img->id,
                $img->property_id,
                $img->path,
                $img->is_primary
            ))->toArray()
        );
    }
}
