<?php

namespace Src\Infrastructure\Persistence\Repositories;

use Src\Domain\Review\Entities\Review;
use Src\Domain\Review\Repositories\ReviewRepositoryInterface;
use Src\Infrastructure\Persistence\Eloquent\Models\ReviewModel;

/**
 * EloquentReviewRepository – Triển khai cụ thể của ReviewRepositoryInterface.
 * Chịu trách nhiệm chuyển đổi qua lại giữa Eloquent Model và Domain Entity.
 */
class EloquentReviewRepository implements ReviewRepositoryInterface
{
    /**
     * Lưu một đánh giá mới vào cơ sở dữ liệu.
     */
    public function save(Review $review): Review
    {
        // Dùng create() vì unique constraint sẽ ngăn trùng lặp ở DB level
        $model = ReviewModel::create([
            'sender_id'   => $review->getSenderId(),
            'receiver_id' => $review->getReceiverId(),
            'rating'      => $review->getRating(),
            'comment'     => $review->getComment(),
        ]);

        // Chuyển đổi Eloquent Model → Domain Entity và trả về
        return $this->toEntity($model);
    }

    /**
     * Lấy tất cả đánh giá mà một người bán nhận được.
     *
     * @return Review[]
     */
    public function findByReceiverId(int $receiverId): array
    {
        return ReviewModel::where('receiver_id', $receiverId)
            ->latest()
            ->get()
            ->map(fn(ReviewModel $model) => $this->toEntity($model))
            ->toArray();
    }

    /**
     * Kiểm tra xem đánh giá đã tồn tại chưa (để tránh trùng lặp trước khi insert).
     */
    public function existsBySenderAndReceiver(int $senderId, int $receiverId): bool
    {
        return ReviewModel::where('sender_id', $senderId)
            ->where('receiver_id', $receiverId)
            ->exists();
    }

    /**
     * Chuyển đổi Eloquent Model → Domain Entity (Mapping).
     * Private helper, không phải contract của interface.
     */
    private function toEntity(ReviewModel $model): Review
    {
        return new Review(
            id:         $model->id,
            senderId:   $model->sender_id,
            receiverId: $model->receiver_id,
            rating:     $model->rating,
            comment:    $model->comment,
            createdAt:  $model->created_at?->toISOString(),
        );
    }
}
