<?php

namespace Src\Interfaces\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SellerResource extends JsonResource
{
    /**
     * Chuyển đổi resource thành mảng (Chỉ thông tin người bán và rating).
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
                'average' => (float) $this['avg_rating'],
                'count'   => (int) $this['review_count'],
            ],
        ];
    }
}
