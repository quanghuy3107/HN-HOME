<?php

namespace Src\Interfaces\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    /**
     * Chuyển đổi resource thành mảng.
     */
    public function toArray($request): array
    {
        return [
            'id'          => $this['id'],
            'sender_id'   => $this['sender_id'],
            'receiver_id' => $this['receiver_id'],
            'rating'      => $this['rating'],
            'comment'     => $this['comment'],
            'created_at'  => $this['created_at'],
        ];
    }
}
