<?php

declare(strict_types=1);

use Deegitalbe\TrustupIoNotificationsContracts\Contracts\WhatsAppMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppTextMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\WhatsAppMessageKind;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\InvalidNotificationDataException;

it('serialises a text message to the Cloud API text body', function (): void {
    $message = new WhatsAppTextMessage(body: 'Merci Marie, le client a été prévenu.', preview_url: true);

    expect($message)->toBeInstanceOf(WhatsAppMessage::class);
    expect($message->kind())->toBe(WhatsAppMessageKind::Text);
    expect($message->toCloudApiBody())->toBe([
        'type' => 'text',
        'text' => [
            'body' => 'Merci Marie, le client a été prévenu.',
            'preview_url' => true,
        ],
    ]);
});

it('refuses a text body outside 1 to 4096 characters', function (string $body): void {
    expect(fn () => new WhatsAppTextMessage(body: $body, preview_url: false))
        ->toThrow(InvalidNotificationDataException::class);
})->with([
    'empty' => '',
    'one character too long' => str_repeat('a', 4097),
]);

it('accepts a text body of exactly 4096 characters', function (): void {
    $message = new WhatsAppTextMessage(body: str_repeat('é', 4096), preview_url: false);

    expect(mb_strlen($message->body))->toBe(4096);
});
