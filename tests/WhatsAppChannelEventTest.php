<?php

declare(strict_types=1);

use Deegitalbe\TrustupIoNotificationsContracts\Enums\ChannelEventKind;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\NotificationChannel;
use Deegitalbe\TrustupIoNotificationsContracts\Events\WhatsAppChannelEvent;

it('round-trips a WhatsAppChannelEvent carrying Meta error code and message', function (): void {
    $data = [
        'send_id' => 'wamid.HBgM',
        'channel' => 'whatsapp',
        'kind' => 'undeliverable',
        'occurred_at' => '2026-12-07T09:12:00+00:00',
        'raw_provider_code' => 'failed',
        'error_code' => '131026',
        'error_message' => 'Message undeliverable',
    ];

    $event = WhatsAppChannelEvent::fromArray($data);

    expect($event->sendId())->toBe('wamid.HBgM')
        ->and($event->channel())->toBe(NotificationChannel::WhatsApp)
        ->and($event->kind())->toBe(ChannelEventKind::Undeliverable)
        ->and($event->occurredAt())->toBe('2026-12-07T09:12:00+00:00')
        ->and($event->rawProviderCode())->toBe('failed')
        ->and($event->errorCode)->toBe('131026')
        ->and($event->errorMessage)->toBe('Message undeliverable')
        ->and($event->toArray())->toBe($data);
});

it('always reports the WhatsApp channel, whatever the array says', function (): void {
    $event = new WhatsAppChannelEvent(
        sendId: 'wamid.1',
        kind: ChannelEventKind::Delivered,
        occurredAt: '2026-12-07T09:12:00+00:00',
        rawProviderCode: 'delivered',
        errorCode: null,
        errorMessage: null,
    );

    expect($event->channel())->toBe(NotificationChannel::WhatsApp)
        ->and($event->toArray()['channel'])->toBe('whatsapp')
        ->and($event->toArray()['error_code'])->toBeNull();
});

it('defaults nullable fields to null when absent from the array', function (): void {
    $event = WhatsAppChannelEvent::fromArray([
        'send_id' => 'wamid.2',
        'kind' => 'delivered',
        'occurred_at' => '2026-12-07T09:12:00+00:00',
    ]);

    expect($event->rawProviderCode())->toBeNull()
        ->and($event->errorCode)->toBeNull()
        ->and($event->errorMessage)->toBeNull();
});
