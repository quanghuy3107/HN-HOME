<?php

use Src\Domain\Property\Entities\Property;

test('it can create a property entity', function () {
    $property = new Property(
        id: 1,
        landlordId: 100,
        title: 'Căn hộ Rivergate',
        description: 'Chung cư cao cấp quận 4',
        price: 15000000.0,
        address: '151 Bến Vân Đồn, Q4',
        type: 'apartment',
        status: 'pending'
    );

    expect($property->getTitle())->toBe('Căn hộ Rivergate');
    expect($property->getPrice())->toBe(15000000.0);
    expect($property->getStatus())->toBe('pending');
});

test('it can approve a property', function () {
    $property = new Property(
        id: 1,
        landlordId: 100,
        title: 'Căn hộ Rivergate',
        description: 'Chung cư cao cấp quận 4',
        price: 15000000.0,
        address: '151 Bến Vân Đồn, Q4',
        type: 'apartment',
        status: 'pending'
    );

    $property->approve();

    expect($property->getStatus())->toBe('approved');
});
