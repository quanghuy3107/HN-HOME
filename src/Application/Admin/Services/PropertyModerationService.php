<?php

namespace Src\Application\Admin\Services;

use Src\Infrastructure\Persistence\Eloquent\Models\PropertyModel;

class PropertyModerationService
{
    /**
     * Thay đổi trạng thái duyệt của tin đăng.
     */
    public function moderate(int $propertyId, string $status): bool
    {
        $property = PropertyModel::findOrFail($propertyId);
        
        // Cập nhật trạng thái kiểm duyệt
        $updateData = ['moderation_status' => $status];

        // Nếu được duyệt, đảm bảo tin cũng ở trạng thái 'available'
        if ($status === 'approved') {
            $updateData['status'] = 'available';
        }

        return $property->update($updateData);
    }

    /**
     * Lấy danh sách tin đăng chờ duyệt.
     */
    public function getPendingProperties()
    {
        return PropertyModel::where('moderation_status', 'pending')->latest()->paginate(20);
    }
}
