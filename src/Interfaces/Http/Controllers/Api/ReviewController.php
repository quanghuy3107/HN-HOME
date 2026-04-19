<?php

namespace Src\Interfaces\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Src\Application\Review\DTOs\PostReviewDTO;
use Src\Application\Review\Services\GetSellerProfileService;
use Src\Application\Review\Services\PostReviewService;
use Src\Interfaces\Http\Requests\PostReviewRequest;
use Src\Interfaces\Http\Resources\ReviewResource;
use Src\Interfaces\Http\Resources\SellerResource;
use Src\Interfaces\Http\Resources\PropertyListResource;
use Src\Domain\Property\Repositories\PropertyRepositoryInterface;

class ReviewController extends Controller
{
    public function __construct(
        private PostReviewService $postReviewService,
        private GetSellerProfileService $getSellerProfileService,
        private PropertyRepositoryInterface $propertyRepository
    ) {}

    /**
     * POST /api/v1/reviews
     * Gửi một đánh giá mới cho người bán.
     */
    public function store(PostReviewRequest $request): JsonResponse
    {
        try {
            $senderId = Auth::id();
            $dto = PostReviewDTO::fromArray($senderId, $request->validated());
            
            $review = $this->postReviewService->execute($dto);

            return response()->json([
                'message' => 'Gửi đánh giá thành công.',
                'data'    => new ReviewResource($review->toArray())
            ], 201);

        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Đã có lỗi xảy ra khi gửi đánh giá.'], 500);
        }
    }

    /**
     * GET /api/v1/sellers/{id}
     * Lấy thông tin cá nhân và điểm đánh giá của người bán.
     */
    public function showSeller(int $id): JsonResponse
    {
        try {
            $profile = $this->getSellerProfileService->execute($id);

            return response()->json([
                'data' => new SellerResource($profile)
            ]);

        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Đã có lỗi xảy ra.'], 500);
        }
    }

    /**
     * GET /api/v1/sellers/{id}/properties
     * Lấy danh sách tất cả các phòng mà người bán đó đang đăng.
     */
    public function sellerProperties(int $id): JsonResponse
    {
        try {
            $properties = $this->propertyRepository->findBySellerId($id);

            return response()->json([
                'data' => PropertyListResource::collection($properties)
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Đã có lỗi xảy ra.'], 500);
        }
    }
}
