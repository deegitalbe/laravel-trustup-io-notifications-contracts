<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Events;

use Deegitalbe\TrustupIoNotificationsContracts\Contracts\ChannelEvent;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\ChannelEventKind;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\NotificationChannel;

final readonly class WhatsAppChannelEvent implements ChannelEvent
{
    public function __construct(
        private string $sendId,
        private ChannelEventKind $kind,
        private string $occurredAt,
        private ?string $rawProviderCode,
        public ?string $errorCode,
        public ?string $errorMessage,
    ) {}

    public function sendId(): string
    {
        return $this->sendId;
    }

    public function channel(): NotificationChannel
    {
        return NotificationChannel::WhatsApp;
    }

    public function kind(): ChannelEventKind
    {
        return $this->kind;
    }

    public function occurredAt(): string
    {
        return $this->occurredAt;
    }

    public function rawProviderCode(): ?string
    {
        return $this->rawProviderCode;
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'send_id' => $this->sendId,
            'channel' => NotificationChannel::WhatsApp->value,
            'kind' => $this->kind->value,
            'occurred_at' => $this->occurredAt,
            'raw_provider_code' => $this->rawProviderCode,
            'error_code' => $this->errorCode,
            'error_message' => $this->errorMessage,
        ];
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): static
    {
        return new self(
            sendId: (string) ($data['send_id'] ?? ''),
            kind: ChannelEventKind::from((string) ($data['kind'] ?? '')),
            occurredAt: (string) ($data['occurred_at'] ?? ''),
            rawProviderCode: isset($data['raw_provider_code']) ? (string) $data['raw_provider_code'] : null,
            errorCode: isset($data['error_code']) ? (string) $data['error_code'] : null,
            errorMessage: isset($data['error_message']) ? (string) $data['error_message'] : null,
        );
    }
}
