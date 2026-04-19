<?php

use Src\Application\Chat\Services\SendMessageService;
use Src\Application\Chat\DTOs\SendMessageDTO;
use Src\Domain\Chat\Repositories\ChatRepositoryInterface;
use Src\Domain\Chat\Entities\Conversation;
use Src\Domain\Chat\Entities\Message;
use Illuminate\Support\Facades\Auth;

beforeEach(function () {
    $this->repository = Mockery::mock(ChatRepositoryInterface::class);
    $this->service = new SendMessageService($this->repository);
});

test('it throws exception if user is not authenticated', function () {
    Auth::shouldReceive('user')->andReturn(null);

    $dto = new SendMessageDTO(10, 'Hello');

    expect(fn() => $this->service->execute($dto))
        ->toThrow(\Exception::class, 'Bạn cần đăng nhập để gửi tin nhắn.');
});

test('it sends message successfully', function () {
    // Giả lập người dùng đã đăng nhập
    $user = (object) ['id' => 20];
    Auth::shouldReceive('user')->andReturn($user);

    $dto = new SendMessageDTO(10, 'Chào bạn');

    // Giả lập tìm hoặc tạo hội thoại
    $conversation = new Conversation(1, 10, 20);
    $this->repository->shouldReceive('findOrCreateConversation')
        ->once()
        ->with(10, 20)
        ->andReturn($conversation);

    // Giả lập lưu tin nhắn
    $savedMessage = new Message(50, 1, 20, 'Chào bạn', false, '2026-04-18 22:30:00');

    $this->repository->shouldReceive('saveMessage')
        ->once()
        ->andReturn($savedMessage);

    // Chạy service
    $result = $this->service->execute($dto);

    expect($result)->toBeInstanceOf(Message::class);
    expect($result->getId())->toBe(50);
    expect($result->getContent())->toBe('Chào bạn');
});
