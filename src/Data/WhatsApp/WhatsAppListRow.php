<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp;

use Deegitalbe\TrustupIoNotificationsContracts\Contracts\Serializable;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\InvalidNotificationDataException;

final readonly class WhatsAppListRow implements Serializable
{
    private const int MAX_ID_LENGTH = 200;

    private const int MAX_TITLE_LENGTH = 24;

    private const int MAX_DESCRIPTION_LENGTH = 72;

    public function __construct(
        public string $id,
        public string $title,
        public ?string $description = null,
    ) {
        if ($id === '' || mb_strlen($id) > self::MAX_ID_LENGTH) {
            throw new InvalidNotificationDataException('A WhatsApp list row id must hold 1 to 200 characters.');
        }

        if ($title === '' || mb_strlen($title) > self::MAX_TITLE_LENGTH) {
            throw new InvalidNotificationDataException('A WhatsApp list row title must hold 1 to 24 characters.');
        }

        if ($description !== null && mb_strlen($description) > self::MAX_DESCRIPTION_LENGTH) {
            throw new InvalidNotificationDataException('A WhatsApp list row description holds at most 72 characters.');
        }
    }

    /** @return array<string, string> */
    public function toCloudApiBody(): array
    {
        return array_filter(
            ['id' => $this->id, 'title' => $this->title, 'description' => $this->description],
            fn (?string $value): bool => $value !== null,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            title: (string) ($data['title'] ?? ''),
            description: isset($data['description']) ? (string) $data['description'] : null,
        );
    }
}
