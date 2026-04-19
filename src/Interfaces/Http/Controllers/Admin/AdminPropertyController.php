<?php

namespace Src\Interfaces\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Src\Application\Admin\Services\PropertyModerationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminPropertyController extends Controller
{
    public function __construct(
        private PropertyModerationService $moderationService
    ) {}

    public function moderate(int $id, Request $request): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:approved,rejected'
        ]);

        $this->moderationService->moderate($id, $request->status);
        
        return response()->json([
            'message' => 'Điều phối tin đăng thành công.'
        ]);
    }

    public function pending(): JsonResponse
    {
        $properties = $this->moderationService->getPendingProperties();
        return response()->json($properties);
    }
}
