<?php

namespace Src\Application\Review\Services;

use Src\Domain\Property\Repositories\PropertyRepositoryInterface;
use Src\Domain\Review\Repositories\ReviewRepositoryInterface;
use Src\Domain\Review\Services\ReviewRatingService;
use Src\Infrastructure\Persistence\Eloquent\Models\UserModel;

/**
 * GetSellerProfileService – Application Service tổng hợp thông tin đầy đủ của người bán.
 *
 * Dữ liệu trả về bao gồm:
 * - Thông tin cá nhân người bán
 * - Điểm đánh giá trung bình (do Domain Service ReviewRatingService tính)
 * - Số lượng đánh giá
 * - Danh sách tin đăng đang hoạt động
 */
class GetSellerProfileService
{
    public function __construct(
        private PropertyRepositoryInterface $propertyRepository,
        private ReviewRepositoryInterface   $reviewRepository,
        private ReviewRatingService         $reviewRatingService,
    ) {}

    /**
     * Lấy toàn bộ thông tin của một người bán theo ID.
     *
     * @return array{seller: UserModel, avg_rating: float, review_count: int, properties: array}
     * @throws \RuntimeException nếu không tìm thấy người bán
     */
    public function execute(int $sellerId): array
    {
        // 1. Tìm người bán trong hệ thống
        $seller = UserModel::find($sellerId);

        if (!$seller) {
            throw new \RuntimeException('Không tìm thấy người bán với ID: ' . $sellerId);
        }

        // 2. Lấy tất cả đánh giá của người bán
        $reviews = $this->reviewRepository->findByReceiverId($sellerId);

        // 3. Dùng Domain Service để tính điểm trung bình
        $avgRating   = $this->reviewRatingService->calculateAverageRating($reviews);
        $reviewCount = $this->reviewRatingService->countReviews($reviews);

        // 4. Lấy danh sách tin đăng đã duyệt của người bán
        $properties = $this->propertyRepository->findBySellerId($sellerId);

        return [
            'seller'       => $seller,
            'avg_rating'   => $avgRating,
            'review_count' => $reviewCount,
            'properties'   => $properties,
        ];
    }
}
