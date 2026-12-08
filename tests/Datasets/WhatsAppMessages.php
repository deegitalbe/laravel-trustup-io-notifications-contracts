<?php

declare(strict_types=1);

use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppButtonsMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppCtaUrlMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppListMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppListRow;
use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppReactionMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppReplyButton;
use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppTemplateButton;
use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppTemplateMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppTextMessage;

dataset('whatsapp messages of every kind', [
    'template' => [fn () => new WhatsAppTemplateMessage(
        name: 'new_demand',
        language: 'fr',
        header_image_url: 'https://cdn.trustup.test/toiture.jpg',
        body_parameters: ['Marie', 'Toiture'],
        buttons: [
            new WhatsAppTemplateButton(type: 'quick_reply', payload: 'interested:1'),
            new WhatsAppTemplateButton(type: 'url', url_suffix: '1234'),
        ],
    )],
    'text' => [fn () => new WhatsAppTextMessage(body: 'Bonjour', preview_url: true)],
    'buttons' => [fn () => new WhatsAppButtonsMessage('Choisissez', [new WhatsAppReplyButton('a', 'Oui'), new WhatsAppReplyButton('b', 'Non')])],
    'list' => [fn () => new WhatsAppListMessage('Choisissez', 'Choisir', [new WhatsAppListRow('a', 'A', 'Premier'), new WhatsAppListRow('b', 'B')], 'Raisons')],
    'cta_url' => [fn () => new WhatsAppCtaUrlMessage('Ouvrez', 'Ouvrir', 'https://pro.trustup.test')],
    'reaction' => [fn () => new WhatsAppReactionMessage('wamid.ABC', "\u{1F44D}")],
]);
