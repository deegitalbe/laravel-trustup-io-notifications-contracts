<?php

declare(strict_types=1);

use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppListMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppListRow;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\WhatsAppMessageKind;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\InvalidNotificationDataException;

it('serialises a list message to the Cloud API interactive list body', function (): void {
    $message = new WhatsAppListMessage(
        body: 'Pourquoi refusez-vous cette demande ?',
        button_label: 'Choisir',
        rows: [
            new WhatsAppListRow(id: 'reason:busy', title: 'Trop occupé', description: 'Pas de disponibilité'),
            new WhatsAppListRow(id: 'reason:far', title: 'Trop loin'),
        ],
        section_title: 'Raisons',
    );

    expect($message->kind())->toBe(WhatsAppMessageKind::List);
    expect($message->toCloudApiBody())->toBe([
        'type' => 'interactive',
        'interactive' => [
            'type' => 'list',
            'body' => ['text' => 'Pourquoi refusez-vous cette demande ?'],
            'action' => [
                'button' => 'Choisir',
                'sections' => [
                    [
                        'title' => 'Raisons',
                        'rows' => [
                            ['id' => 'reason:busy', 'title' => 'Trop occupé', 'description' => 'Pas de disponibilité'],
                            ['id' => 'reason:far', 'title' => 'Trop loin'],
                        ],
                    ],
                ],
            ],
        ],
    ]);
});

it('leaves the section title out of the list body when none is given', function (): void {
    $message = new WhatsAppListMessage(
        body: 'Choisissez',
        button_label: 'Choisir',
        rows: [new WhatsAppListRow(id: 'a', title: 'A')],
        section_title: null,
    );

    expect($message->toCloudApiBody()['interactive']['action']['sections'])->toBe([
        ['rows' => [['id' => 'a', 'title' => 'A']]],
    ]);
});

it('refuses a list message that breaks a WhatsApp limit', function (Closure $build): void {
    expect($build)->toThrow(InvalidNotificationDataException::class);
})->with([
    'no row' => [fn () => new WhatsAppListMessage('Choisissez', 'Choisir', [])],
    '11 rows' => [fn () => new WhatsAppListMessage('Choisissez', 'Choisir', array_map(
        fn (int $index): WhatsAppListRow => new WhatsAppListRow("row-{$index}", "Ligne {$index}"),
        range(1, 11),
    ))],
    'row title of 25 characters' => [fn () => new WhatsAppListRow('a', str_repeat('t', 25))],
    'empty row title' => [fn () => new WhatsAppListRow('a', '')],
    'row id of 201 characters' => [fn () => new WhatsAppListRow(str_repeat('i', 201), 'A')],
    'empty row id' => [fn () => new WhatsAppListRow('', 'A')],
    'row description of 73 characters' => [fn () => new WhatsAppListRow('a', 'A', str_repeat('d', 73))],
    'button label of 21 characters' => [fn () => new WhatsAppListMessage('Choisissez', str_repeat('l', 21), [new WhatsAppListRow('a', 'A')])],
    'empty button label' => [fn () => new WhatsAppListMessage('Choisissez', '', [new WhatsAppListRow('a', 'A')])],
    'section title of 25 characters' => [fn () => new WhatsAppListMessage('Choisissez', 'Choisir', [new WhatsAppListRow('a', 'A')], str_repeat('s', 25))],
    'empty body' => [fn () => new WhatsAppListMessage('', 'Choisir', [new WhatsAppListRow('a', 'A')])],
    'body of 4097 characters' => [fn () => new WhatsAppListMessage(str_repeat('b', 4097), 'Choisir', [new WhatsAppListRow('a', 'A')])],
]);

it('accepts a list message exactly at every WhatsApp limit', function (): void {
    $rows = array_map(
        fn (int $index): WhatsAppListRow => new WhatsAppListRow(str_repeat('i', 200), str_repeat('t', 24), str_repeat('d', 72)),
        range(1, 10),
    );

    $message = new WhatsAppListMessage(str_repeat('b', 4096), str_repeat('l', 20), $rows, str_repeat('s', 24));

    expect($message->rows)->toHaveCount(10);
});
