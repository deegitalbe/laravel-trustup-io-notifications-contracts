<?php

declare(strict_types=1);

use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppReactionMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\WhatsAppMessageKind;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\InvalidNotificationDataException;

it('serialises a reaction message to the Cloud API reaction body', function (): void {
    $message = new WhatsAppReactionMessage(
        message_id: 'wamid.HBgLMzI0NzAwMDAwMDAVAgASGBQzQTdBQjM',
        emoji: "\u{1F44D}",
    );

    expect($message->kind())->toBe(WhatsAppMessageKind::Reaction);
    expect($message->toCloudApiBody())->toBe([
        'type' => 'reaction',
        'reaction' => [
            'message_id' => 'wamid.HBgLMzI0NzAwMDAwMDAVAgASGBQzQTdBQjM',
            'emoji' => "\u{1F44D}",
        ],
    ]);
});

it('refuses a reaction without a message id or without an emoji', function (string $messageId, string $emoji): void {
    expect(fn () => new WhatsAppReactionMessage($messageId, $emoji))
        ->toThrow(InvalidNotificationDataException::class);
})->with([
    'empty message id' => ['', "\u{1F44D}"],
    'empty emoji' => ['wamid.ABC', ''],
]);
