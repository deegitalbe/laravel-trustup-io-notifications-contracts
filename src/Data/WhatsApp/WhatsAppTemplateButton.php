<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp;

use Deegitalbe\TrustupIoNotificationsContracts\Contracts\Serializable;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\InvalidNotificationDataException;

final readonly class WhatsAppTemplateButton implements Serializable
{
    public const string TYPE_QUICK_REPLY = 'quick_reply';

    public const string TYPE_URL = 'url';

    private const int MAX_PAYLOAD_LENGTH = 256;

    public function __construct(
        public string $type,
        public ?string $payload = null,
        public ?string $url_suffix = null,
    ) {
        match ($type) {
            self::TYPE_QUICK_REPLY => $this->assertPayload($payload),
            self::TYPE_URL => $this->assertUrlSuffix($url_suffix),
            default => throw new InvalidNotificationDataException("Unknown WhatsApp template button type [{$type}]."),
        };
    }

    private function assertPayload(?string $payload): void
    {
        if ($payload === null || $payload === '' || mb_strlen($payload) > self::MAX_PAYLOAD_LENGTH) {
            throw new InvalidNotificationDataException('A WhatsApp quick reply payload must hold 1 to 256 characters.');
        }
    }

    private function assertUrlSuffix(?string $urlSuffix): void
    {
        if ($urlSuffix === null || $urlSuffix === '') {
            throw new InvalidNotificationDataException('A WhatsApp url button needs a non-empty url suffix.');
        }
    }

    public function toArray(): array
    {
        return [
            'type' => $this->type,
            'payload' => $this->payload,
            'url_suffix' => $this->url_suffix,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            type: (string) ($data['type'] ?? ''),
            payload: isset($data['payload']) ? (string) $data['payload'] : null,
            url_suffix: isset($data['url_suffix']) ? (string) $data['url_suffix'] : null,
        );
    }
}
