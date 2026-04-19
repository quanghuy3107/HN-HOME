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

    public function findById(int $id): ?Property
    {
        $model = PropertyModel::find($id);

        if (!$model) {
            return null;
        }

        return new Property(
            id: $model->id,
            landlordId: $model->landlord_id,
            title: $model->title,
            description: $model->description,
            price: (float) $model->price,
            address: $model->address,
            type: $model->type,
            status: $model->status
        );
    }

    public function delete(int $id): bool
    {
        return (bool) PropertyModel::destroy($id);
    }
}
