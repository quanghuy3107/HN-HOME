<?php

namespace Src\Application\Review\Services;

use Src\Application\Review\DTOs\PostReviewDTO;
use Src\Domain\Review\Entities\Review;
use Src\Domain\Review\Repositories\ReviewRepositoryInterface;
use Src\Infrastructure\Persistence\Eloquent\Models\ConversationModel;

/**
 * PostReviewService – Application Service xử lý luồng gửi đánh giá.
 *
 * Business Rules được thực thi:
 * 1. Người gửi phải đã có tương tác (cuộc hội thoại) với người bán.
 * 2. Người gửi chưa từng đánh giá người bán này trước đó.
 * 3. Review Entity tự validate rating (1-5) và không tự đánh giá mình.
 */
class PostReviewService
{
    public function __construct(
        private ReviewRepositoryInterface $reviewRepository,
    ) {}

    /**
     * Thực thi việc gửi đánh giá.
     *
     * @throws \RuntimeException Nếu vi phạm business rule
     */
    public function execute(PostReviewDTO $dto): Review
    {
        // Rule 1: Kiểm tra đã có tương tác (tin nhắn) chưa.
        // Người mua phải đã nhắn tin với người bán ít nhất một lần.
        $hasInteraction = ConversationModel::where(function ($query) use ($dto) {
            // Trường hợp người gửi review là tenant (người thuê)
            $query->where('tenant_id', $dto->senderId)
                  ->where('landlord_id', $dto->receiverId);
        })->orWhere(function ($query) use ($dto) {
            // Trường hợp ngược lại (landlord đánh giá tenant)
            $query->where('landlord_id', $dto->senderId)
                  ->where('tenant_id', $dto->receiverId);
        })->exists();

        if (!$hasInteraction) {
            throw new \RuntimeException(
                'Bạn chỉ có thể đánh giá sau khi đã có liên hệ/trao đổi với người dùng này.'
            );
        }

        // Rule 2: Kiểm tra chưa đánh giá người bán này trước đó
        if ($this->reviewRepository->existsBySenderAndReceiver($dto->senderId, $dto->receiverId)) {
            throw new \RuntimeException(
                'Bạn đã đánh giá người dùng này rồi. Mỗi người chỉ được đánh giá một lần.'
            );
        }

        // Rule 3 (được đảm bảo bởi Entity): Tạo Review Entity – sẽ throw exception nếu rating không hợp lệ
        $review = new Review(
            id:         null,
            senderId:   $dto->senderId,
            receiverId: $dto->receiverId,
            rating:     $dto->rating,
            comment:    $dto->comment,
        );

        // Lưu vào repository và trả về entity đã được persist
        return $this->reviewRepository->save($review);
    }
}
