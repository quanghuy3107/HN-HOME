<?php

namespace Src\Interfaces\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Src\Application\Chat\Services\SendMessageService;
use Src\Application\Chat\DTOs\SendMessageDTO;
use Exception;

class ChatController extends Controller
{
    public function __construct(
        private SendMessageService $sendMessageService
    ) {}

    public function sendMessage(Request $request): JsonResponse
    {
        $request->validate([
            'receiver_id' => 'required|integer',
            'content'     => 'required|string',
        ]);

        try {
            $dto = SendMessageDTO::fromArray($request->all());
            $message = $this->sendMessageService->execute($dto);

            return response()->json([
                'message' => 'Tin nhắn đã được gửi và lưu trữ vĩnh viễn.',
                'data'    => $message->toArray()
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 403);
        }
    }
}
