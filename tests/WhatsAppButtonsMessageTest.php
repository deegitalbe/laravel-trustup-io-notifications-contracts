<?php

declare(strict_types=1);

use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppButtonsMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppReplyButton;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\WhatsAppMessageKind;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\InvalidNotificationDataException;

it('serialises a buttons message to the Cloud API interactive button body', function (): void {
    $message = new WhatsAppButtonsMessage(
        body: 'Êtes-vous intéressé par cette demande ?',
        buttons: [
            new WhatsAppReplyButton(id: 'interested:5678', title: 'Intéressé'),
            new WhatsAppReplyButton(id: 'declined:5678', title: 'Pas intéressé'),
        ],
    );

    expect($message->kind())->toBe(WhatsAppMessageKind::Buttons);
    expect($message->toCloudApiBody())->toBe([
        'type' => 'interactive',
        'interactive' => [
            'type' => 'button',
            'body' => ['text' => 'Êtes-vous intéressé par cette demande ?'],
            'action' => [
                'buttons' => [
                    ['type' => 'reply', 'reply' => ['id' => 'interested:5678', 'title' => 'Intéressé']],
                    ['type' => 'reply', 'reply' => ['id' => 'declined:5678', 'title' => 'Pas intéressé']],
                ],
            ],
        ],
    ]);
});

it('refuses a buttons message that breaks a WhatsApp limit', function (Closure $build): void {
    expect($build)->toThrow(InvalidNotificationDataException::class);
})->with([
    'no button' => [fn () => new WhatsAppButtonsMessage('Choisissez', [])],
    'four buttons' => [fn () => new WhatsAppButtonsMessage('Choisissez', [
        new WhatsAppReplyButton('a', 'A'),
        new WhatsAppReplyButton('b', 'B'),
        new WhatsAppReplyButton('c', 'C'),
        new WhatsAppReplyButton('d', 'D'),
    ])],
    'title of 21 characters' => [fn () => new WhatsAppButtonsMessage('Choisissez', [new WhatsAppReplyButton('a', str_repeat('t', 21))])],
    'empty title' => [fn () => new WhatsAppButtonsMessage('Choisissez', [new WhatsAppReplyButton('a', '')])],
    'duplicate titles' => [fn () => new WhatsAppButtonsMessage('Choisissez', [
        new WhatsAppReplyButton('a', 'Oui'),
        new WhatsAppReplyButton('b', 'Oui'),
    ])],
    'empty id' => [fn () => new WhatsAppButtonsMessage('Choisissez', [new WhatsAppReplyButton('', 'Oui')])],
    'id of 257 characters' => [fn () => new WhatsAppButtonsMessage('Choisissez', [new WhatsAppReplyButton(str_repeat('i', 257), 'Oui')])],
    'empty body' => [fn () => new WhatsAppButtonsMessage('', [new WhatsAppReplyButton('a', 'Oui')])],
    'body of 1025 characters' => [fn () => new WhatsAppButtonsMessage(str_repeat('b', 1025), [new WhatsAppReplyButton('a', 'Oui')])],
]);

it('accepts a buttons message exactly at every WhatsApp limit', function (): void {
    $message = new WhatsAppButtonsMessage(str_repeat('b', 1024), [
        new WhatsAppReplyButton(str_repeat('i', 256), str_repeat('a', 20)),
        new WhatsAppReplyButton('b', str_repeat('b', 20)),
        new WhatsAppReplyButton('c', str_repeat('c', 20)),
    ]);

    expect($message->buttons)->toHaveCount(3);
});
