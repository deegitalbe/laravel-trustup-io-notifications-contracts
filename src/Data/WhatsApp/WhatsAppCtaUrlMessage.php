<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp;

use Deegitalbe\TrustupIoNotificationsContracts\Contracts\WhatsAppMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\WhatsAppMessageKind;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\InvalidNotificationDataException;

final readonly class WhatsAppCtaUrlMessage implements WhatsAppMessage
{
    private const int MAX_BODY_LENGTH = 1024;

    private const int MAX_BUTTON_LABEL_LENGTH = 20;

    public function __construct(
        public string $body,
        public string $button_label,
        public string $url,
    ) {
        if ($body === '' || mb_strlen($body) > self::MAX_BODY_LENGTH) {
            throw new InvalidNotificationDataException('A WhatsApp cta url body must hold 1 to 1024 characters.');
        }

        if ($button_label === '' || mb_strlen($button_label) > self::MAX_BUTTON_LABEL_LENGTH) {
            throw new InvalidNotificationDataException('A WhatsApp cta url button label must hold 1 to 20 characters.');
        }

        if (! str_starts_with($url, 'https://')) {
            throw new InvalidNotificationDataException('A WhatsApp cta url must start with https://.');
        }
    }

    public function kind(): WhatsAppMessageKind
    {
        return WhatsAppMessageKind::CtaUrl;
    }

    public function toCloudApiBody(): array
    {
        return [
            'type' => 'interactive',
            'interactive' => [
                'type' => 'cta_url',
                'body' => ['text' => $this->body],
                'action' => [
                    'name' => 'cta_url',
                    'parameters' => [
                        'display_text' => $this->button_label,
                        'url' => $this->url,
                    ],
                ],
            ],
        ];
    }

    public function toArray(): array
    {
        return [
            'kind' => $this->kind()->value,
            'body' => $this->body,
            'button_label' => $this->button_label,
            'url' => $this->url,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            body: (string) ($data['body'] ?? ''),
            button_label: (string) ($data['button_label'] ?? ''),
            url: (string) ($data['url'] ?? ''),
        );
    }
}
