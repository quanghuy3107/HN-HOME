<?php

namespace Src\Application\Chat\DTOs;

class SendMessageDTO
{
    public function __construct(
        public readonly int $receiverId,
        public readonly string $content
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            receiverId: $data['receiver_id'],
            content: $data['content']
        );
    }
}
