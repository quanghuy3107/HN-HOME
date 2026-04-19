<?php

namespace Src\Domain\Property\Entities;

class PropertyImage
{
    public function __construct(
        private ?int $id,
        private int $propertyId,
        private string $path,
        private bool $isPrimary = false
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPropertyId(): int
    {
        return $this->propertyId;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function isPrimary(): bool
    {
        return $this->isPrimary;
    }

    public function setAsPrimary(): void
    {
        $this->isPrimary = true;
    }

    public function unsetPrimary(): void
    {
        $this->isPrimary = false;
    }

    public function toArray(): array
    {
        return [
            'id'          => $this->id,
            'property_id' => $this->propertyId,
            'path'        => $this->path,
            'is_primary'  => $this->isPrimary,
        ];
    }
}
