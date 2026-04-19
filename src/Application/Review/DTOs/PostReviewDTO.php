<?php

namespace Src\Application\Review\DTOs;

/**
 * PostReviewDTO – Data Transfer Object mang dữ liệu từ Request vào Application Service.
 * Bất biến (immutable) để đảm bảo tính toàn vẹn dữ liệu trong luồng xử lý.
 */
class PostReviewDTO
{
    public function __construct(
        public readonly int     $senderId,    // ID người đánh giá (lấy từ JWT token)
        public readonly int     $receiverId,  // ID người bán được đánh giá
        public readonly int     $rating,      // Điểm sao 1-5
        public readonly ?string $comment,     // Nội dung bình luận (tùy chọn)
    ) {}

    /**
     * Tạo DTO từ mảng dữ liệu đã được validate (từ FormRequest).
     */
    public static function fromArray(int $senderId, array $data): self
    {
        return new self(
            senderId:   $senderId,
            receiverId: (int) $data['receiver_id'],
            rating:     (int) $data['rating'],
            comment:    $data['comment'] ?? null,
        );
    }
}
