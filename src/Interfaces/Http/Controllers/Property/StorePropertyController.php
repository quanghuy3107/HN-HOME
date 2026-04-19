<?php

namespace Interfaces\Http\Controllers\Property;

use App\Http\Controllers\Controller;
use Application\Property\Actions\RegisterPropertyAction;
use Application\Property\DTOs\PropertyDTO;
use Illuminate\Http\JsonResponse;
use Interfaces\Http\Requests\Property\StorePropertyRequest;

class StorePropertyController extends Controller
{
    public function __construct(
        private RegisterPropertyAction $action
    ) {}

    public function __invoke(StorePropertyRequest $request): JsonResponse
    {
        // 1. Transform Request to Application DTO
        $dto = PropertyDTO::fromRequest(
            $request->validated(),
            auth()->id() ?? 1 // Demo fallback
        );

        // 2. Call Application Service
        $property = $this->action->execute($dto);

        // 3. Return JSON Response (Could use an API Resource here)
        return response()->json([
            'message' => 'Property registered successfully in strict DDD flow!',
            'data' => [
                'id' => $property->getId(),
                'title' => $property->getTitle(),
                'status' => $property->getStatus(),
                'formatted_price' => $property->getPrice()->format(),
            ]
        ], 201);
    }
}
