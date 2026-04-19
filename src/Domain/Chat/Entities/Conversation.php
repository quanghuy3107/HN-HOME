<?php

namespace Src\Domain\Chat\Entities;

class Conversation
{
    public function __construct(
        private ?int $id,
        private int $landlordId,
        private int $tenantId,
        private ?string $lastMessageAt = null
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLandlordId(): int
    {
        return $this->landlordId;
    }

    public function getTenantId(): int
    {
        return $this->tenantId;
    }

    public function getLastMessageAt(): ?string
    {
        return $this->lastMessageAt;
    }

    public function toArray(): array
    {
        return [
            'id'              => $this->id,
            'landlord_id'     => $this->landlordId,
            'tenant_id'       => $this->tenantId,
            'last_message_at' => $this->lastMessageAt,
        ];
    }
}
