<?php

use Domain\Property\Entities\Property;
use Domain\Property\ValueObjects\Price;

test('it can create a property entity with valid data', function () {
    $price = new Price(1000000, 'VND');
    $property = Property::create(1, 'Phòng trọ giá rẻ', 'Mô tả chi tiết', $price);

    expect($property->getTitle())->toBe('Phòng trọ giá rẻ')
        ->and($property->getPrice()->getAmount())->toBe(1000000.0)
        ->and($property->getStatus())->toBe('available');
});

test('it throws exception for negative price', function () {
    expect(fn() => new Price(-1))
        ->toThrow(InvalidArgumentException::class, 'Price cannot be negative.');
});

test('it can publish a property', function () {
    $price = new Price(500000, 'VND');
    $property = new Property(1, 1, 'Title', 'Desc', $price, 'draft');

    $property->publish();

    expect($property->getStatus())->toBe('available');
});

test('it can mark property as sold', function () {
    $price = new Price(2000, 'USD');
    $property = Property::create(1, 'Elite Villa', 'Luxury', $price);

    $property->markAsSold();

    expect($property->getStatus())->toBe('sold');
});
