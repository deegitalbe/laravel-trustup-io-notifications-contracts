<?php

declare(strict_types=1);

use Deegitalbe\TrustupIoNotificationsContracts\Data\MarketplaceProWhatsAppNotificationData;
use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppTextMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\EventDirection;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\NotificationChannel;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\NotificationType;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\Source;
use Deegitalbe\TrustupIoNotificationsContracts\Envelope;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\InvalidEnvelopeException;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\UnknownNotificationTypeException;
use Deegitalbe\TrustupIoNotificationsContracts\Inbound\InboundPayload;
use Deegitalbe\TrustupIoNotificationsContracts\Inbound\InboundReplyReference;
use Deegitalbe\TrustupIoNotificationsContracts\Serialization\EnvelopeSerializer;

/** @return array<string, mixed> */
function makeWhatsAppTextMessage(): array
{
    return [
        'from' => '32470000000',
        'id' => 'wamid.IN1',
        'timestamp' => '1796634720',
        'type' => 'text',
        'text' => ['body' => 'Bonjour, je suis disponible demain.'],
    ];
}

it('round-trips an inbound envelope without in_reply_to through encode and decode', function (): void {
    $payload = new InboundPayload(
        source: Source::Marketplace,
        channel: NotificationChannel::WhatsApp,
        providerMessageId: 'wamid.IN1',
        from: '32470000000',
        receivedAt: '2026-12-07T09:12:00+00:00',
        profileName: 'Jean Dupont',
        inReplyTo: null,
        raw: makeWhatsAppTextMessage(),
    );
    $envelope = new Envelope(Envelope::CURRENT_VERSION, EventDirection::Inbound, $payload);

    $serializer = new EnvelopeSerializer;
    $encoded = $serializer->encode($envelope);
    $decoded = $serializer->decode($encoded);

    expect($encoded['direction'])->toBe('inbound')
        ->and($encoded['payload']['in_reply_to'])->toBeNull()
        ->and($encoded['payload']['provider_message_id'])->toBe('wamid.IN1')
        ->and($decoded->direction)->toBe(EventDirection::Inbound)
        ->and($decoded->payload)->toEqual($payload);
});

it('round-trips an inbound envelope carrying the send it replies to', function (): void {
    $reply = new InboundReplyReference(
        sendId: '01JD7ZK3M4N5P6Q7R8S9T0V1W2',
        eventId: '6f1d2c3b-4a5e-4d0e-9a51-0b8f5c1e2f4a',
        providerMessageId: 'wamid.OUT1',
        type: NotificationType::MarketplaceProWhatsAppNotification,
        data: new MarketplaceProWhatsAppNotificationData(
            reference: '9b2f6c1e-3d4a-4f7b-9c1d-2e5f6a7b8c9d',
            demand_id: 1234,
            demand_professional_id: 5678,
            purpose: 'new_demand',
            message: new WhatsAppTextMessage(body: 'Nouvelle demande.', preview_url: false),
        ),
    );
    $payload = new InboundPayload(
        source: Source::Marketplace,
        channel: NotificationChannel::WhatsApp,
        providerMessageId: 'wamid.IN2',
        from: '32470000000',
        receivedAt: '2026-12-07T09:12:00+00:00',
        profileName: null,
        inReplyTo: $reply,
        raw: ['from' => '32470000000', 'id' => 'wamid.IN2', 'context' => ['id' => 'wamid.OUT1']],
    );

    $serializer = new EnvelopeSerializer;
    $encoded = $serializer->encode(new Envelope(Envelope::CURRENT_VERSION, EventDirection::Inbound, $payload));
    $decoded = $serializer->decode($encoded);

    expect($encoded['payload']['in_reply_to'])->toBe([
        'send_id' => '01JD7ZK3M4N5P6Q7R8S9T0V1W2',
        'event_id' => '6f1d2c3b-4a5e-4d0e-9a51-0b8f5c1e2f4a',
        'provider_message_id' => 'wamid.OUT1',
        'type' => 'marketplace.pro-whatsapp.notification',
        'data' => $payload->inReplyTo->data->toArray(),
    ])
        ->and($decoded->payload->inReplyTo->sendId)->toBe('01JD7ZK3M4N5P6Q7R8S9T0V1W2')
        ->and($decoded->payload->inReplyTo->data)->toEqual($reply->data)
        ->and($decoded->payload)->toEqual($payload);
});

it('rejects an inbound payload whose channel is not a known channel', function (): void {
    $wire = [
        'source' => 'marketplace',
        'channel' => 'telegram',
        'provider_message_id' => 'wamid.IN3',
        'from' => '32470000000',
        'received_at' => '2026-12-07T09:12:00+00:00',
        'profile_name' => null,
        'in_reply_to' => null,
        'raw' => makeWhatsAppTextMessage(),
    ];

    expect(fn () => InboundPayload::fromArray($wire))
        ->toThrow(InvalidEnvelopeException::class, 'Invalid notification channel [telegram].');
});

it('rejects an inbound payload whose source is not a known source', function (): void {
    $wire = [
        'source' => 'legacy',
        'channel' => 'whatsapp',
        'provider_message_id' => 'wamid.IN4',
        'from' => '32470000000',
        'received_at' => '2026-12-07T09:12:00+00:00',
        'profile_name' => null,
        'in_reply_to' => null,
        'raw' => makeWhatsAppTextMessage(),
    ];

    expect(fn () => InboundPayload::fromArray($wire))
        ->toThrow(InvalidEnvelopeException::class, 'Invalid notification source [legacy].');
});

it('rejects an inbound reply reference whose type is not a known notification type', function (): void {
    $wire = [
        'source' => 'marketplace',
        'channel' => 'whatsapp',
        'provider_message_id' => 'wamid.IN5',
        'from' => '32470000000',
        'received_at' => '2026-12-07T09:12:00+00:00',
        'profile_name' => null,
        'in_reply_to' => [
            'send_id' => '01JD7ZK3M4N5P6Q7R8S9T0V1W2',
            'event_id' => null,
            'provider_message_id' => 'wamid.OUT1',
            'type' => 'marketplace.unknown.notification',
            'data' => [],
        ],
        'raw' => makeWhatsAppTextMessage(),
    ];

    expect(fn () => InboundPayload::fromArray($wire))
        ->toThrow(UnknownNotificationTypeException::class);
});
