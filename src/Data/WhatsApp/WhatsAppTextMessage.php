<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp;

use Deegitalbe\TrustupIoNotificationsContracts\Contracts\WhatsAppMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\WhatsAppMessageKind;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\InvalidNotificationDataException;

final readonly class WhatsAppTextMessage implements WhatsAppMessage
{
    private const int MAX_BODY_LENGTH = 4096;

    public function __construct(
        public string $body,
        public bool $preview_url = false,
    ) {
        if ($body === '' || mb_strlen($body) > self::MAX_BODY_LENGTH) {
            throw new InvalidNotificationDataException('A WhatsApp text body must hold 1 to 4096 characters.');
        }
    }

    public function kind(): WhatsAppMessageKind
    {
        return WhatsAppMessageKind::Text;
    }

    public function toCloudApiBody(): array
    {
        return [
            'type' => 'text',
            'text' => [
                'body' => $this->body,
                'preview_url' => $this->preview_url,
            ],
        ];
    }

    public function toArray(): array
    {
        return [
            'kind' => $this->kind()->value,
            'body' => $this->body,
            'preview_url' => $this->preview_url,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            body: (string) ($data['body'] ?? ''),
            preview_url: (bool) ($data['preview_url'] ?? false),
        );
    }
}
