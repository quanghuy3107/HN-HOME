<?php

namespace Src\Interfaces\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Src\Infrastructure\Persistence\Eloquent\Models\UserModel;

class ContactController extends Controller
{
    public function showContact(int $landlordId): JsonResponse
    {
        $landlord = UserModel::findOrFail($landlordId);

        // API trả về thông tin liên lạc khi nhấn 'Xem liên hệ'
        return response()->json([
            'landlord_id'  => $landlord->id,
            'name'         => $landlord->name,
            'phone_number' => $landlord->phone_number,
            'zalo_link'    => $landlord->zalo_link,
            'zalo_direct'  => $landlord->zalo_link ? "https://zalo.me/" . $landlord->phone_number : null
        ]);
    }
}
