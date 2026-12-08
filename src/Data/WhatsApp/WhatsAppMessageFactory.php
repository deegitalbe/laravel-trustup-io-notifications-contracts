<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp;

use Deegitalbe\TrustupIoNotificationsContracts\Contracts\WhatsAppMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\WhatsAppMessageKind;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\InvalidNotificationDataException;

final class WhatsAppMessageFactory
{
    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): WhatsAppMessage
    {
        $kind = WhatsAppMessageKind::tryFrom((string) ($data['kind'] ?? ''));

        if ($kind === null) {
            throw new InvalidNotificationDataException('A WhatsApp message needs a known [kind].');
        }

        return $kind->messageClass()::fromArray($data);
    }
}
