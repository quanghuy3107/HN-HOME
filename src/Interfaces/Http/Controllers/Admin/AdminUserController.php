<?php

namespace Src\Interfaces\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Src\Application\Admin\Services\AdminUserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function __construct(
        private AdminUserService $userService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $users = $this->userService->listUsers($request->all());
        return response()->json($users);
    }

    public function updateStatus(int $id, Request $request): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:active,banned'
        ]);

        try {
            $this->userService->updateStatus($id, $request->status);
            return response()->json(['message' => 'Cập nhật trạng thái người dùng thành công.']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
