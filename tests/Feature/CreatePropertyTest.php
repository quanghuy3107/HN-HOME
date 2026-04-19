<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Infrastructure\Persistence\Eloquent\Models\PropertyModel;

uses(RefreshDatabase::class);

test('landlord can create a property listing via API', function () {
    $payload = [
        'landlord_id' => 1,
        'title'       => 'Phòng trọ giá rẻ',
        'description' => 'Phòng rộng 20m2, gần trường Đại học',
        'price'       => 3500000.0,
        'address'     => '123 Đường ABC, Quận 1',
        'type'        => 'room'
    ];

    $response = $this->postJson(route('properties.store'), $payload);

    $response->assertStatus(201)
             ->assertJson([
                 'message' => 'Tạo tin đăng thành công.',
                 'data'    => [
                     'title' => 'Phòng trọ giá rẻ',
                     'type'  => 'room'
                 ]
             ]);

    $this->assertDatabaseHas('properties', [
        'title' => 'Phòng trọ giá rẻ',
        'price' => 3500000.0
    ]);
});

test('it validates required fields for property creation', function () {
    $response = $this->postJson(route('properties.store'), []);

    $response->assertStatus(422)
             ->assertJsonValidationErrors(['landlord_id', 'title', 'price', 'type']);
});
