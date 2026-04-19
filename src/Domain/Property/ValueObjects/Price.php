<?php

namespace Domain\Property\ValueObjects;

final class Price
{
    private float $amount;
    private string $currency;

    public function __construct(float $amount, string $currency = 'VND')
    {
        if ($amount < 0) {
            throw new \InvalidArgumentException("Price cannot be negative.");
        }

        $this->amount = $amount;
        $this->currency = $currency;
    }

    public function getAmount(): float { return $this->amount; }
    public function getCurrency(): string { return $this->currency; }

    public function equals(Price $other): bool
    {
        return $this->amount === $other->amount && $this->currency === $other->currency;
    }

    public function format(): string
    {
        return number_format($this->amount, 0, '.', ',') . ' ' . $this->currency;
    }
}
