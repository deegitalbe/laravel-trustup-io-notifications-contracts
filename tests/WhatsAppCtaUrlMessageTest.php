<?php

declare(strict_types=1);

use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppCtaUrlMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\WhatsAppMessageKind;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\InvalidNotificationDataException;

it('serialises a cta url message to the Cloud API interactive cta_url body', function (): void {
    $message = new WhatsAppCtaUrlMessage(
        body: 'Répondez au client depuis votre espace.',
        button_label: 'Ouvrir',
        url: 'https://pro.trustup.test/demandes/1234',
    );

    expect($message->kind())->toBe(WhatsAppMessageKind::CtaUrl);
    expect($message->toCloudApiBody())->toBe([
        'type' => 'interactive',
        'interactive' => [
            'type' => 'cta_url',
            'body' => ['text' => 'Répondez au client depuis votre espace.'],
            'action' => [
                'name' => 'cta_url',
                'parameters' => [
                    'display_text' => 'Ouvrir',
                    'url' => 'https://pro.trustup.test/demandes/1234',
                ],
            ],
        ],
    ]);
});

it('refuses a cta url message that breaks a WhatsApp limit', function (string $body, string $label, string $url): void {
    expect(fn () => new WhatsAppCtaUrlMessage($body, $label, $url))
        ->toThrow(InvalidNotificationDataException::class);
})->with([
    'empty body' => ['', 'Ouvrir', 'https://pro.trustup.test'],
    'body of 1025 characters' => [str_repeat('b', 1025), 'Ouvrir', 'https://pro.trustup.test'],
    'empty button label' => ['Texte', '', 'https://pro.trustup.test'],
    'button label of 21 characters' => ['Texte', str_repeat('l', 21), 'https://pro.trustup.test'],
    'http url' => ['Texte', 'Ouvrir', 'http://pro.trustup.test'],
    'url without scheme' => ['Texte', 'Ouvrir', 'pro.trustup.test'],
    'empty url' => ['Texte', 'Ouvrir', ''],
]);

it('accepts a cta url message exactly at every WhatsApp limit', function (): void {
    $message = new WhatsAppCtaUrlMessage(str_repeat('b', 1024), str_repeat('l', 20), 'https://pro.trustup.test');

    expect($message->url)->toBe('https://pro.trustup.test');
});
