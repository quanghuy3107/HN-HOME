<?php

namespace Src\Interfaces\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Src\Application\Property\Services\CreatePropertyService;
use Src\Application\Property\DTOs\CreatePropertyDTO;
use Src\Interfaces\Http\Requests\CreatePropertyRequest;
use Src\Interfaces\Http\Resources\PropertyResource;
use Illuminate\Http\JsonResponse;

class PropertyController extends Controller
{
    public function __construct(
        private CreatePropertyService $createPropertyService
    ) {}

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
