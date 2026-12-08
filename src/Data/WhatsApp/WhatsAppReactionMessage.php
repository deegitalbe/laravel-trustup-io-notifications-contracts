<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp;

use Deegitalbe\TrustupIoNotificationsContracts\Contracts\WhatsAppMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\WhatsAppMessageKind;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\InvalidNotificationDataException;

final readonly class WhatsAppReactionMessage implements WhatsAppMessage
{
    public function __construct(
        public string $message_id,
        public string $emoji,
    ) {
        if ($message_id === '' || $emoji === '') {
            throw new InvalidNotificationDataException('A WhatsApp reaction needs a message id and an emoji.');
        }
    }

    public function kind(): WhatsAppMessageKind
    {
        return WhatsAppMessageKind::Reaction;
    }

    public function toCloudApiBody(): array
    {
        return [
            'type' => 'reaction',
            'reaction' => [
                'message_id' => $this->message_id,
                'emoji' => $this->emoji,
            ],
        ];
    }

    public function toArray(): array
    {
        return [
            'kind' => $this->kind()->value,
            'message_id' => $this->message_id,
            'emoji' => $this->emoji,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            message_id: (string) ($data['message_id'] ?? ''),
            emoji: (string) ($data['emoji'] ?? ''),
        );
    }
}
