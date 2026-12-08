<?php

declare(strict_types=1);

use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppTemplateButton;
use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppTemplateMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\WhatsAppMessageKind;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\InvalidNotificationDataException;

it('serialises a template message to the Cloud API template body', function (): void {
    $message = new WhatsAppTemplateMessage(
        name: 'new_demand',
        language: 'fr',
        header_image_url: 'https://cdn.trustup.test/workfields/toiture.jpg',
        body_parameters: ['Marie', 'Toiture', 'Bruxelles'],
        buttons: [
            new WhatsAppTemplateButton(type: 'quick_reply', payload: 'interested:5678'),
            new WhatsAppTemplateButton(type: 'quick_reply', payload: 'declined:5678'),
            new WhatsAppTemplateButton(type: 'url', url_suffix: '1234?token=abc'),
        ],
    );

    expect($message->kind())->toBe(WhatsAppMessageKind::Template);
    expect($message->toCloudApiBody())->toBe([
        'type' => 'template',
        'template' => [
            'name' => 'new_demand',
            'language' => ['code' => 'fr'],
            'components' => [
                [
                    'type' => 'header',
                    'parameters' => [
                        ['type' => 'image', 'image' => ['link' => 'https://cdn.trustup.test/workfields/toiture.jpg']],
                    ],
                ],
                [
                    'type' => 'body',
                    'parameters' => [
                        ['type' => 'text', 'text' => 'Marie'],
                        ['type' => 'text', 'text' => 'Toiture'],
                        ['type' => 'text', 'text' => 'Bruxelles'],
                    ],
                ],
                [
                    'type' => 'button',
                    'sub_type' => 'quick_reply',
                    'index' => '0',
                    'parameters' => [['type' => 'payload', 'payload' => 'interested:5678']],
                ],
                [
                    'type' => 'button',
                    'sub_type' => 'quick_reply',
                    'index' => '1',
                    'parameters' => [['type' => 'payload', 'payload' => 'declined:5678']],
                ],
                [
                    'type' => 'button',
                    'sub_type' => 'url',
                    'index' => '2',
                    'parameters' => [['type' => 'text', 'text' => '1234?token=abc']],
                ],
            ],
        ],
    ]);
});

it('leaves components out of the body for a template without variables', function (): void {
    $message = new WhatsAppTemplateMessage(name: 'welcome', language: 'nl_BE');

    expect($message->toCloudApiBody())->toBe([
        'type' => 'template',
        'template' => [
            'name' => 'welcome',
            'language' => ['code' => 'nl_BE'],
        ],
    ]);
});

it('refuses a template message that breaks a WhatsApp limit', function (Closure $build): void {
    expect($build)->toThrow(InvalidNotificationDataException::class);
})->with([
    'empty name' => [fn () => new WhatsAppTemplateMessage(name: '', language: 'fr')],
    'empty language' => [fn () => new WhatsAppTemplateMessage(name: 'new_demand', language: '')],
    '11 buttons' => [fn () => new WhatsAppTemplateMessage(
        name: 'new_demand',
        language: 'fr',
        buttons: array_map(
            fn (int $index): WhatsAppTemplateButton => new WhatsAppTemplateButton(type: 'quick_reply', payload: "p{$index}"),
            range(1, 11),
        ),
    )],
    'three url buttons' => [fn () => new WhatsAppTemplateMessage(
        name: 'new_demand',
        language: 'fr',
        buttons: array_map(
            fn (int $index): WhatsAppTemplateButton => new WhatsAppTemplateButton(type: 'url', url_suffix: "s{$index}"),
            range(1, 3),
        ),
    )],
    'payload of 257 characters' => [fn () => new WhatsAppTemplateButton(type: 'quick_reply', payload: str_repeat('p', 257))],
    'empty payload' => [fn () => new WhatsAppTemplateButton(type: 'quick_reply', payload: '')],
    'quick reply without payload' => [fn () => new WhatsAppTemplateButton(type: 'quick_reply')],
    'url button without suffix' => [fn () => new WhatsAppTemplateButton(type: 'url')],
    'unknown button type' => [fn () => new WhatsAppTemplateButton(type: 'phone_number', payload: 'x')],
]);

it('accepts a template message exactly at every WhatsApp limit', function (): void {
    $buttons = [
        ...array_map(
            fn (int $index): WhatsAppTemplateButton => new WhatsAppTemplateButton(type: 'quick_reply', payload: str_repeat('p', 256)),
            range(1, 8),
        ),
        new WhatsAppTemplateButton(type: 'url', url_suffix: 'a'),
        new WhatsAppTemplateButton(type: 'url', url_suffix: 'b'),
    ];

    $message = new WhatsAppTemplateMessage(name: 'new_demand', language: 'fr', buttons: $buttons);

    expect($message->buttons)->toHaveCount(10);
});
