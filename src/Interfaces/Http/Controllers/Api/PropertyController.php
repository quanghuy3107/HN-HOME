<?php

namespace Src\Interfaces\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Src\Application\Property\Services\CreatePropertyService;
use Src\Application\Property\Services\SearchPropertyService;
use Src\Application\Property\DTOs\CreatePropertyDTO;
use Src\Application\Property\DTOs\SearchPropertyDTO;
use Src\Interfaces\Http\Requests\CreatePropertyRequest;
use Src\Interfaces\Http\Resources\PropertyResource;
use Src\Interfaces\Http\Resources\PropertyListResource;
use Src\Interfaces\Http\Resources\PropertyDetailResource;
use Src\Domain\Property\Repositories\PropertyRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function __construct(
        private CreatePropertyService $createPropertyService,
        private SearchPropertyService $searchPropertyService,
        private PropertyRepositoryInterface $repository
    ) {}

    /**
     * GET /api/properties
     * Tìm kiếm và hiển thị danh sách phòng trọ.
     */
    public function index(Request $request): JsonResponse
    {
        $dto = SearchPropertyDTO::fromRequest($request->all());
        $paginator = $this->searchPropertyService->execute($dto);

        return response()->json([
            'data' => PropertyListResource::collection($paginator->items()),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page'    => $paginator->lastPage(),
                'total'        => $paginator->total(),
            ]
        ]);
    }

    /**
     * GET /api/properties/{id}
     * Hiển thị chi tiết một phòng trọ.
     */
    public function show(int $id): JsonResponse
    {
        $property = $this->repository->findById($id);

        if (!$property) {
            return response()->json(['message' => 'Phòng trọ không tồn tại hoặc đã bị gỡ.'], 404);
        }

        return response()->json([
            'data' => new PropertyDetailResource($property)
        ]);
    }

    /**
     * POST /api/properties
     * Tạo tin đăng mới (Landlord only).
     */
    public function store(CreatePropertyRequest $request): JsonResponse
    {
        $dto = CreatePropertyDTO::fromArray($request->validated());
        
        $property = $this->createPropertyService->execute($dto);

        return response()->json([
            'message' => 'Tạo tin đăng thành công.',
            'data'    => new PropertyResource($property)
        ], 201);
    }
}
