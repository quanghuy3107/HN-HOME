<?php

namespace Src\Infrastructure\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * ReviewModel – Eloquent Model ánh xạ tới bảng `reviews`.
 * Chỉ tồn tại ở Infrastructure Layer, Domain Layer không biết đến class này.
 */
class ReviewModel extends Model
{
    protected $table = 'reviews';

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'rating',
        'comment',
    ];

    /**
     * Người gửi đánh giá (tenant/buyer).
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(UserModel::class, 'sender_id');
    }

    /**
     * Người nhận đánh giá (landlord/seller).
     */
    public function receiver(): BelongsTo
    {
        return $this->belongsTo(UserModel::class, 'receiver_id');
    }
}
