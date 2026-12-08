<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Inbound;

use Deegitalbe\TrustupIoNotificationsContracts\Contracts\NotificationData;
use Deegitalbe\TrustupIoNotificationsContracts\Contracts\Serializable;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\NotificationType;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\UnknownNotificationTypeException;
use Deegitalbe\TrustupIoNotificationsContracts\Support\EchoedNotificationData;

final readonly class InboundReplyReference implements Serializable
{
    public function __construct(
        public string $sendId,
        public ?string $eventId,
        public string $providerMessageId,
        public NotificationType $type,
        public NotificationData $data,
    ) {}

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'send_id' => $this->sendId,
            'event_id' => $this->eventId,
            'provider_message_id' => $this->providerMessageId,
            'type' => $this->type->value,
            'data' => EchoedNotificationData::toArray($this->data),
        ];
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        $typeValue = $data['type'] ?? null;
        $type = NotificationType::tryFrom((string) $typeValue);

        if ($type === null) {
            throw new UnknownNotificationTypeException("Unknown notification type [{$typeValue}].");
        }

        return new self(
            sendId: (string) ($data['send_id'] ?? ''),
            eventId: isset($data['event_id']) ? (string) $data['event_id'] : null,
            providerMessageId: (string) ($data['provider_message_id'] ?? ''),
            type: $type,
            data: EchoedNotificationData::fromArray($type, (array) ($data['data'] ?? [])),
        );
    }
}
