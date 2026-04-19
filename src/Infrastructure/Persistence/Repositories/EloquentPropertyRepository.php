<?php

namespace Infrastructure\Persistence\Repositories;

use Domain\Property\Entities\Property;
use Domain\Property\ValueObjects\Price;
use Domain\Property\Repositories\PropertyRepositoryInterface;
use Infrastructure\Persistence\Eloquent\Models\PropertyModel;

class EloquentPropertyRepository implements PropertyRepositoryInterface
{
    public function findById(int $id): ?Property
    {
        $model = PropertyModel::find($id);

        if (!$model) return null;

        return new Property(
            $model->id,
            $model->user_id,
            $model->title,
            $model->description,
            new Price($model->price, $model->currency),
            $model->status
        );
    }

    public function save(Property $property): Property
    {
        $model = PropertyModel::updateOrCreate(
            ['id' => $property->getId()],
            [
                'user_id'     => $property->getOwnerId(),
                'title'       => $property->getTitle(),
                'description' => $property->getDescription(),
                'price'       => $property->getPrice()->getAmount(),
                'currency'    => $property->getPrice()->getCurrency(),
                'status'      => $property->getStatus(),
            ]
        );

        return new Property(
            $model->id,
            $model->user_id,
            $model->title,
            $model->description,
            new Price($model->price, $model->currency),
            $model->status
        );
    }

    public function delete(int $id): void
    {
        PropertyModel::destroy($id);
    }
}
