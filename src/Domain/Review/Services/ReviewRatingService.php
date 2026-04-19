<?php

namespace Src\Domain\Review\Services;

use Src\Domain\Review\Entities\Review;

/**
 * ReviewRatingService – Domain Service tính điểm đánh giá trung bình.
 *
 * Lý do tách thành Domain Service (thay vì method trong Entity):
 * Logic tính điểm trung bình liên quan đến TẬP HỢP nhiều Review,
 * không phải hành vi của một Review đơn lẻ, nên nó thuộc về Domain Service.
 */
class ReviewRatingService
{
    /**
     * Tính điểm trung bình (Average Rating) từ một mảng các Review.
     *
     * @param Review[] $reviews Danh sách đánh giá của người bán
     * @return float Điểm trung bình (0.0 nếu chưa có đánh giá nào)
     */
    public function calculateAverageRating(array $reviews): float
    {
        if (empty($reviews)) {
            return 0.0;
        }

        $totalRating = array_sum(
            array_map(fn(Review $review) => $review->getRating(), $reviews)
        );

        // Làm tròn đến 1 chữ số thập phân (ví dụ: 4.3, 3.7)
        return round($totalRating / count($reviews), 1);
    }

    /**
     * Đếm tổng số lượt đánh giá.
     *
     * @param Review[] $reviews
     */
    public function countReviews(array $reviews): int
    {
        return count($reviews);
    }
}
