<?php

namespace Src\Domain\Review\Repositories;

use Src\Domain\Review\Entities\Review;

/**
 * ReviewRepositoryInterface – Contract (hợp đồng) cho việc lưu trữ và truy vấn đánh giá.
 * Domain Layer chỉ biết về interface này, không biết Eloquent hay MySQL.
 */
interface ReviewRepositoryInterface
{
    /**
     * Lưu một đánh giá mới vào hệ thống.
     */
    public function save(Review $review): Review;

    /**
     * Lấy tất cả đánh giá mà một người dùng nhận được (theo receiver_id).
     *
     * @return Review[]
     */
    public function findByReceiverId(int $receiverId): array;

    /**
     * Kiểm tra xem người mua (sender) đã đánh giá người bán (receiver) chưa.
     */
    public function existsBySenderAndReceiver(int $senderId, int $receiverId): bool;
}
