<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp;

use Deegitalbe\TrustupIoNotificationsContracts\Contracts\Serializable;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\InvalidNotificationDataException;

final readonly class WhatsAppReplyButton implements Serializable
{
    private const int MAX_ID_LENGTH = 256;

    private const int MAX_TITLE_LENGTH = 20;

    public function __construct(
        public string $id,
        public string $title,
    ) {
        if ($id === '' || mb_strlen($id) > self::MAX_ID_LENGTH) {
            throw new InvalidNotificationDataException('A WhatsApp reply button id must hold 1 to 256 characters.');
        }

        if ($title === '' || mb_strlen($title) > self::MAX_TITLE_LENGTH) {
            throw new InvalidNotificationDataException('A WhatsApp reply button title must hold 1 to 20 characters.');
        }
    }

    public function toArray(): array
    {
        return ['id' => $this->id, 'title' => $this->title];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            title: (string) ($data['title'] ?? ''),
        );
    }
}
