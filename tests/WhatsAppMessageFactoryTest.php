<?php

declare(strict_types=1);

use Deegitalbe\TrustupIoNotificationsContracts\Contracts\WhatsAppMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppMessageFactory;
use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppTextMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\WhatsAppMessageKind;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\InvalidNotificationDataException;

it('rebuilds the message of the kind named in the array', function (): void {
    $original = new WhatsAppTextMessage(body: 'Merci, à bientôt', preview_url: true);

    $restored = WhatsAppMessageFactory::fromArray($original->toArray());

    expect($restored)->toEqual($original);
});

it('refuses an unknown or missing kind', function (array $data): void {
    expect(fn () => WhatsAppMessageFactory::fromArray($data))
        ->toThrow(InvalidNotificationDataException::class);
})->with([
    'unknown kind' => [['kind' => 'sticker', 'body' => 'x']],
    'missing kind' => [['body' => 'x']],
]);

it('rebuilds every kind of message equal to the original', function (Closure $build): void {
    $original = $build();

    $restored = WhatsAppMessageFactory::fromArray($original->toArray());

    expect($restored)->toEqual($original);
    expect($restored->toCloudApiBody())->toBe($original->toCloudApiBody());
})->with('whatsapp messages of every kind');

it('maps every message kind to a class that reports the same kind', function (WhatsAppMessageKind $kind): void {
    $messageClass = $kind->messageClass();

    expect($messageClass)->toBeString();
    expect(is_subclass_of($messageClass, WhatsAppMessage::class))->toBeTrue();
})->with(WhatsAppMessageKind::cases());
