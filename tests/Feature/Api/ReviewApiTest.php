<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Infrastructure\Persistence\Eloquent\Models\UserModel;
use Src\Infrastructure\Persistence\Eloquent\Models\PropertyModel;
use Src\Infrastructure\Persistence\Eloquent\Models\ConversationModel;
use Src\Infrastructure\Persistence\Eloquent\Models\ReviewModel;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('người dùng có thể gửi đánh giá cho người bán sau khi đã nhắn tin', function () {
    // 1. Tạo data giả
    $landlord = UserModel::create([
        'name' => 'Landlord A',
        'email' => 'landlord@test.com',
        'password' => Hash::make('password'),
        'phone_number' => '0901234567'
    ]);

    $tenant = UserModel::create([
        'name' => 'Tenant B',
        'email' => 'tenant@test.com',
        'password' => Hash::make('password'),
        'phone_number' => '0907654321'
    ]);

    // Tạo cuộc hội thoại giả
    ConversationModel::create([
        'landlord_id' => $landlord->id,
        'tenant_id' => $tenant->id,
        'last_message_at' => now()
    ]);

    // 2. Thực hiện request
    $response = $this->actingAs($tenant, 'api')->postJson('/api/v1/reviews', [
        'receiver_id' => $landlord->id,
        'rating' => 5,
        'comment' => 'Dịch vụ rất tốt!'
    ]);

    // 3. Assert
    $response->assertStatus(201)
             ->assertJsonPath('message', 'Gửi đánh giá thành công.')
             ->assertJsonPath('data.rating', 5);

    $this->assertDatabaseHas('reviews', [
        'sender_id' => $tenant->id,
        'receiver_id' => $landlord->id,
        'rating' => 5
    ]);
});

test('người dùng không thể gửi đánh giá nếu chưa có tương tác/nhắn tin', function () {
    $landlord = UserModel::create([
        'name' => 'Landlord A',
        'email' => 'landlord@test.com',
        'password' => Hash::make('password'),
        'phone_number' => '0901234567'
    ]);

    $tenant = UserModel::create([
        'name' => 'Tenant B',
        'email' => 'tenant@test.com',
        'password' => Hash::make('password'),
        'phone_number' => '0907654321'
    ]);

    // KHÔNG tạo hội thoại

    $response = $this->actingAs($tenant, 'api')->postJson('/api/v1/reviews', [
        'receiver_id' => $landlord->id,
        'rating' => 5,
        'comment' => 'Hack review'
    ]);

    $response->assertStatus(400)
             ->assertJsonPath('message', 'Bạn chỉ có thể đánh giá sau khi đã có liên hệ/trao đổi với người dùng này.');
});

test('người dùng không thể đánh giá một người bán hai lần', function () {
    $landlord = UserModel::create(['name' => 'L', 'email' => 'l@t.c', 'password' => 'p', 'phone_number' => '1']);
    $tenant = UserModel::create(['name' => 'T', 'email' => 't@t.c', 'password' => 'p', 'phone_number' => '2']);
    
    ConversationModel::create(['landlord_id' => $landlord->id, 'tenant_id' => $tenant->id]);
    
    // Đã có 1 review
    ReviewModel::create([
        'sender_id' => $tenant->id,
        'receiver_id' => $landlord->id,
        'rating' => 4
    ]);

    $response = $this->actingAs($tenant, 'api')->postJson('/api/v1/reviews', [
        'receiver_id' => $landlord->id,
        'rating' => 1
    ]);

    $response->assertStatus(400)
             ->assertJsonPath('message', 'Bạn đã đánh giá người dùng này rồi. Mỗi người chỉ được đánh giá một lần.');
});

test('có thể lấy profile người bán cùng điểm trung bình và danh sách tin đăng riêng biệt', function () {
    $landlord = UserModel::create([
        'name' => 'Seller Master',
        'email' => 'master@test.com',
        'password' => Hash::make('password'),
        'phone_number' => '088888888'
    ]);

    // Tạo các đánh giá giả
    ReviewModel::create(['sender_id' => 998, 'receiver_id' => $landlord->id, 'rating' => 5]);
    ReviewModel::create(['sender_id' => 999, 'receiver_id' => $landlord->id, 'rating' => 4]);

    // Tạo tin đăng giả
    PropertyModel::create([
        'landlord_id' => $landlord->id,
        'title' => 'Phòng cao cấp Q1',
        'description' => 'Mô tả...',
        'price' => 5000000,
        'address' => 'HCM',
        'type' => 'apartment',
        'status' => 'available',
        'moderation_status' => 'approved'
    ]);

    // 1. Kiểm tra API Profile
    $profileResponse = $this->getJson("/api/v1/sellers/{$landlord->id}");
    $profileResponse->assertStatus(200)
             ->assertJsonPath('data.name', 'Seller Master')
             ->assertJsonPath('data.rating.average', 4.5)
             ->assertJsonPath('data.rating.count', 2)
             ->assertJsonMissing('data.properties');

    // 2. Kiểm tra API Properties
    $propertiesResponse = $this->getJson("/api/v1/sellers/{$landlord->id}/properties");
    $propertiesResponse->assertStatus(200)
             ->assertJsonCount(1, 'data')
             ->assertJsonPath('data.0.title', 'Phòng cao cấp Q1');
});
