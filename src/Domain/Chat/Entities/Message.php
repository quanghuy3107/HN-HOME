<?php

namespace Src\Domain\Chat\Entities;

class Message
{
    public function __construct(
        private ?int $id,
        private int $conversationId,
        private int $senderId,
        private string $content,
        private bool $isRead = false,
        private ?string $createdAt = null
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getConversationId(): int
    {
        return $this->conversationId;
    }

    public function getSenderId(): int
    {
        return $this->senderId;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function isRead(): bool
    {
        return $this->isRead;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function toArray(): array
    {
        return [
            'id'              => $this->id,
            'conversation_id' => $this->conversationId,
            'sender_id'       => $this->senderId,
            'content'         => $this->content,
            'is_read'         => $this->isRead,
            'created_at'      => $this->createdAt,
        ];
    }
}
