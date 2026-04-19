<?php

namespace Src\Interfaces\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SellerProfileResource extends JsonResource
{
    /**
     * Chuyển đổi resource thành mảng.
     */
    public function toArray($request): array
    {
        $seller = $this['seller'];

        return [
            'id'           => $seller->id,
            'name'         => $seller->name,
            'email'        => $seller->email,
            'phone_number' => $seller->phone_number,
            'rating'       => [
                'average' => $this['avg_rating'],
                'count'   => $this['review_count'],
            ],
            'properties'   => PropertyListResource::collection($this['properties']),
        ];
    }
}
