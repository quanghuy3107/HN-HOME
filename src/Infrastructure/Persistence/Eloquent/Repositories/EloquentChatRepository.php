<?php

namespace Src\Infrastructure\Persistence\Eloquent\Repositories;

use Src\Domain\Chat\Entities\Conversation;
use Src\Domain\Chat\Entities\Message;
use Src\Domain\Chat\Repositories\ChatRepositoryInterface;
use Src\Infrastructure\Persistence\Eloquent\Models\ConversationModel;
use Src\Infrastructure\Persistence\Eloquent\Models\MessageModel;

class EloquentChatRepository implements ChatRepositoryInterface
{
    public function findOrCreateConversation(int $landlordId, int $tenantId): Conversation
    {
        $model = ConversationModel::firstOrCreate([
            'landlord_id' => $landlordId,
            'tenant_id'   => $tenantId,
        ]);

        return new Conversation(
            id: $model->id,
            landlordId: $model->landlord_id,
            tenantId: $model->tenant_id,
            lastMessageAt: $model->last_message_at
        );
    }

    public function saveMessage(Message $message): Message
    {
        $model = MessageModel::create([
            'conversation_id' => $message->getConversationId(),
            'sender_id'       => $message->getSenderId(),
            'content'         => $message->getContent(),
            'is_read'         => $message->isRead(),
        ]);

        // Cập nhật last_message_at cho hội thoại
        ConversationModel::where('id', $message->getConversationId())
            ->update(['last_message_at' => $model->created_at]);

        return new Message(
            id: $model->id,
            conversationId: $model->conversation_id,
            senderId: $model->sender_id,
            content: $model->content,
            isRead: $model->is_read,
            createdAt: $model->created_at->toDateTimeString()
        );
    }

    public function getConversationHistory(int $conversationId): array
    {
        $models = MessageModel::where('conversation_id', $conversationId)
            ->orderBy('created_at', 'asc')
            ->get();

        return $models->map(fn($m) => new Message(
            id: $m->id,
            conversationId: $m->conversation_id,
            senderId: $m->sender_id,
            content: $m->content,
            isRead: $m->is_read,
            createdAt: $m->created_at->toDateTimeString()
        ))->toArray();
    }
}
