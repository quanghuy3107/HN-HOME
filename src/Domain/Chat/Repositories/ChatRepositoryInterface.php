<?php

namespace Src\Domain\Chat\Repositories;

use Src\Domain\Chat\Entities\Conversation;
use Src\Domain\Chat\Entities\Message;

interface ChatRepositoryInterface
{
    public function findOrCreateConversation(int $landlordId, int $tenantId): Conversation;
    public function saveMessage(Message $message): Message;
    public function getConversationHistory(int $conversationId): array;
}
