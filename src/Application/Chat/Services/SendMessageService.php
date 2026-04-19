<?php

namespace Src\Application\Chat\Services;

use Illuminate\Support\Facades\Auth;
use Src\Domain\Chat\Entities\Message;
use Src\Domain\Chat\Repositories\ChatRepositoryInterface;
use Src\Application\Chat\DTOs\SendMessageDTO;
use Src\Infrastructure\Broadcasting\Events\MessageSent;
use Exception;

class SendMessageService
{
    public function __construct(
        private ChatRepositoryInterface $repository
    ) {}

    /**
     * @throws Exception
     */
    public function execute(SendMessageDTO $dto): Message
    {
        // 1. Kiểm tra Authentication (Passport)
        $user = Auth::user();

        if (!$user) {
            throw new Exception("Bạn cần đăng nhập để gửi tin nhắn.");
        }

        // 2. Tìm hoặc tạo hội thoại (Giả định tenant là người gửi, landlord là receiver)
        $conversation = $this->repository->findOrCreateConversation(
            landlordId: $dto->receiverId,
            tenantId: $user->id
        );

        // 3. Tạo Entity Message
        $message = new Message(
            id: null,
            conversationId: $conversation->getId(),
            senderId: $user->id,
            content: $dto->content,
            isRead: false
        );

        // 4. Lưu tin nhắn vĩnh viễn (Persistence)
        $savedMessage = $this->repository->saveMessage($message);

        // 5. Broadcast Realtime qua Redis (Infrastructure)
        broadcast(new MessageSent($savedMessage))->toOthers();

        return $savedMessage;
    }
}
