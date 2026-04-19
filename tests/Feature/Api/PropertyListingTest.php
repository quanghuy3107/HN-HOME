<?php

namespace Tests\Feature\Api;

use Infrastructure\Persistence\Eloquent\Models\PropertyModel;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('it can register a new property via API', function () {
    $payload = [
        'title'       => 'Phòng trọ cao cấp Quận 1',
        'description' => 'Đầy đủ tiện nghi, an ninh tốt.',
        'price'       => 5500000,
        'currency'    => 'VND',
        'category_id' => 1 // Giả định category đã tồn tại
    ];

    // Gửi request đến controller (giả định route đã được định nghĩa)
    $response = $this->postJson('/api/properties', $payload);

    $response->assertStatus(201)
        ->assertJsonPath('message', 'Property registered successfully in strict DDD flow!')
        ->assertJsonPath('data.title', 'Phòng trọ cao cấp Quận 1');

    // Kiểm tra trong database (Infrastructure layer)
    $this->assertDatabaseHas('properties', [
        'title' => 'Phòng trọ cao cấp Quận 1',
        'price' => 5500000
    ]);
});

test('it validates required fields when registering a property', function () {
    $response = $this->postJson('/api/properties', []);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['title', 'description', 'price']);
});
