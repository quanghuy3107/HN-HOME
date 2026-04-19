<?php

namespace Src\Domain\Review\Entities;

/**
 * Entity Review – Đại diện cho một đánh giá mà người mua/thuê gửi cho người bán.
 * Lớp này hoàn toàn thuần PHP, không phụ thuộc framework (framework-agnostic).
 */
class Review
{
    public function __construct(
        private ?int    $id,
        private int     $senderId,     // ID người mua/thuê (người gửi đánh giá)
        private int     $receiverId,   // ID người bán/cho thuê (người nhận đánh giá)
        private int     $rating,       // Điểm từ 1 đến 5 sao
        private ?string $comment,      // Nội dung đánh giá (có thể để trống)
        private ?string $createdAt = null
    ) {
        // Validate rating ngay tại Domain để đảm bảo tính toàn vẹn dữ liệu
        if ($rating < 1 || $rating > 5) {
            throw new \InvalidArgumentException('Rating phải nằm trong khoảng từ 1 đến 5.');
        }

        // Người gửi và nhận không được là cùng một người
        if ($senderId === $receiverId) {
            throw new \InvalidArgumentException('Người dùng không thể tự đánh giá chính mình.');
        }
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSenderId(): int
    {
        return $this->senderId;
    }

    public function getReceiverId(): int
    {
        return $this->receiverId;
    }

    public function getRating(): int
    {
        return $this->rating;
    }

    public function getComment(): ?string
    {
        return $this->comment;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function toArray(): array
    {
        return [
            'id'          => $this->id,
            'sender_id'   => $this->senderId,
            'receiver_id' => $this->receiverId,
            'rating'      => $this->rating,
            'comment'     => $this->comment,
            'created_at'  => $this->createdAt,
        ];
    }
}
