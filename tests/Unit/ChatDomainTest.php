<?php

use Src\Domain\Chat\Entities\Conversation;
use Src\Domain\Chat\Entities\Message;

test('it can create a conversation entity', function () {
    $conversation = new Conversation(
        id: 1,
        landlordId: 10,
        tenantId: 20,
        lastMessageAt: '2026-04-18 22:00:00'
    );

    expect($conversation->getId())->toBe(1);
    expect($conversation->getLandlordId())->toBe(10);
    expect($conversation->getTenantId())->toBe(20);
    expect($conversation->getLastMessageAt())->toBe('2026-04-18 22:00:00');
});

test('it can create a message entity', function () {
    $message = new Message(
        id: 1,
        conversationId: 1,
        senderId: 20,
        content: 'Chào chủ nhà, tôi muốn xem phòng.',
        isRead: false,
        createdAt: '2026-04-18 22:05:00'
    );

    expect($message->getContent())->toBe('Chào chủ nhà, tôi muốn xem phòng.');
    expect($message->getSenderId())->toBe(20);
    expect($message->isRead())->toBeFalse();
});

test('it can convert message entity to array', function () {
    $message = new Message(
        id: 5,
        conversationId: 1,
        senderId: 10,
        content: 'Vâng, mời bạn ghé xem.',
        isRead: true
    );

    $array = $message->toArray();

    expect($array)->toBeArray();
    expect($array['content'])->toBe('Vâng, mời bạn ghé xem.');
    expect($array['is_read'])->toBeTrue();
});
