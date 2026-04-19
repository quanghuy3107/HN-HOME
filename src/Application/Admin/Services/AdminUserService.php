<?php

namespace Src\Application\Admin\Services;

use Src\Infrastructure\Persistence\Eloquent\Models\UserModel;
use Illuminate\Pagination\LengthAwarePaginator;

class AdminUserService
{
    /**
     * Lấy danh sách người dùng với phân trang và tìm kiếm.
     */
    public function listUsers(array $filters = []): LengthAwarePaginator
    {
        $query = UserModel::with('roles')->latest();

        if (!empty($filters['keyword'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['keyword']}%")
                  ->orWhere('email', 'like', "%{$filters['keyword']}%")
                  ->orWhere('phone_number', 'like', "%{$filters['keyword']}%");
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->paginate($filters['per_page'] ?? 20);
    }

    /**
     * Cập nhật trạng thái người dùng (Khóa/Mở khóa).
     */
    public function updateStatus(int $userId, string $status): bool
    {
        $user = UserModel::findOrFail($userId);
        
        // Không cho phép tự khóa chính mình
        if ($user->id === auth()->id()) {
            throw new \Exception('Bạn không thể tự khóa tài khoản của chính mình.');
        }

        return $user->update(['status' => $status]);
    }
}
