<?php

namespace Src\Domain\Property\Entities;

use Src\Domain\Property\ValueObjects\PropertyStatus;

class Property
{
    public function __construct(
        private ?int $id,
        private int $landlordId,
        private string $title,
        private string $description,
        private float $price,
        private string $address,
        private string $type,
        private string $status = 'pending',
        private array $images = [], // Array of PropertyImage entities
        private ?array $landlord = null // Dữ liệu chủ nhà (name, phone, etc.)
    ) {}

    public function getLandlord(): ?array
    {
        return $this->landlord;
    }

    public function setLandlord(array $landlord): void
    {
        $this->landlord = $landlord;
    }

    public function getImages(): array
    {
        return $this->images;
    }

    public function addImage(PropertyImage $image): void
    {
        $this->images[] = $image;
    }

    public function setImages(array $images): void
    {
        $this->images = $images;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLandlordId(): int
    {
        return $this->landlordId;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    // Business Logic
    public function approve(): void
    {
        $this->status = 'approved';
    }

    public function reject(): void
    {
        $this->status = 'rejected';
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'landlord_id' => $this->landlordId,
            'title' => $this->title,
            'description' => $this->description,
            'price' => $this->price,
            'address' => $this->address,
            'type' => $this->type,
            'status' => $this->status,
        ];
    }
}
