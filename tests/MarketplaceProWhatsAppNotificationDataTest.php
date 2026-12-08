<?php

declare(strict_types=1);

use Deegitalbe\TrustupIoNotificationsContracts\Contracts\WhatsAppCapable;
use Deegitalbe\TrustupIoNotificationsContracts\Data\MarketplaceProWhatsAppNotificationData;
use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppTextMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\NotificationChannel;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\NotificationType;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\Source;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\InvalidNotificationDataException;
use Deegitalbe\TrustupIoNotificationsContracts\Request\Recipient;
use Deegitalbe\TrustupIoNotificationsContracts\Request\RequestPayload;

function makeProWhatsAppData(): MarketplaceProWhatsAppNotificationData
{
    return new MarketplaceProWhatsAppNotificationData(
        reference: '9b2f6c1e-3d4a-4f7b-9c1d-2e5f6a7b8c9d',
        demand_id: 1234,
        demand_professional_id: 5678,
        purpose: 'thanks',
        message: new WhatsAppTextMessage(body: 'Merci, le client a été prévenu.', preview_url: false),
    );
}

it('round-trips the WhatsApp type through a request payload', function (): void {
    $original = new RequestPayload(
        type: NotificationType::MarketplaceProWhatsAppNotification,
        recipient: Recipient::anonymous(email: null, phone: '+32470000000', deviceTokens: [], locale: 'fr-BE'),
        data: makeProWhatsAppData(),
        channels: [NotificationChannel::WhatsApp],
    );

    $restored = RequestPayload::fromArray($original->toArray());

    expect($restored->type)->toBe(NotificationType::MarketplaceProWhatsAppNotification);
    expect($restored->data)->toEqual(makeProWhatsAppData());
    expect($restored->channels)->toBe([NotificationChannel::WhatsApp]);
});

it('serialises the fields in the agreed order and exposes the message as a WhatsApp capability', function (): void {
    $data = makeProWhatsAppData();

    expect($data)->toBeInstanceOf(WhatsAppCapable::class);
    expect($data->toWhatsApp())->toBe($data->message);
    expect($data->notificationType())->toBe(NotificationType::MarketplaceProWhatsAppNotification);
    expect(array_keys($data->toArray()))->toBe(['reference', 'demand_id', 'demand_professional_id', 'purpose', 'message']);
    expect($data->toArray()['message'])->toBe([
        'kind' => 'text',
        'body' => 'Merci, le client a été prévenu.',
        'preview_url' => false,
    ]);
    expect(NotificationType::MarketplaceProWhatsAppNotification->source())->toBe(Source::Marketplace);
    expect(NotificationType::MarketplaceProWhatsAppNotification->value)->toBe('marketplace.pro-whatsapp.notification');
});

it('refuses an array without a message, without a reference or with an unknown message kind', function (array $overrides, array $removed): void {
    $data = array_diff_key([...makeProWhatsAppData()->toArray(), ...$overrides], array_flip($removed));

    expect(fn () => MarketplaceProWhatsAppNotificationData::fromArray($data))
        ->toThrow(InvalidNotificationDataException::class);
})->with([
    'missing message' => [[], ['message']],
    'missing reference' => [[], ['reference']],
    'unknown message kind' => [['message' => ['kind' => 'sticker']], []],
]);

it('round-trips a request payload of every WhatsApp message kind', function (Closure $build): void {
    $original = new RequestPayload(
        type: NotificationType::MarketplaceProWhatsAppNotification,
        recipient: Recipient::anonymous(email: null, phone: '+32470000000', deviceTokens: [], locale: 'nl-BE'),
        data: new MarketplaceProWhatsAppNotificationData('ref-1', null, null, 'customer_reply', $build()),
        channels: null,
    );

    $restored = RequestPayload::fromArray($original->toArray());

    expect($restored->data)->toEqual($original->data);
})->with('whatsapp messages of every kind');
