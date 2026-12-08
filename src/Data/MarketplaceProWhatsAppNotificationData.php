<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Data;

use Deegitalbe\TrustupIoNotificationsContracts\Contracts\NotificationData;
use Deegitalbe\TrustupIoNotificationsContracts\Contracts\WhatsAppCapable;
use Deegitalbe\TrustupIoNotificationsContracts\Contracts\WhatsAppMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Data\Concerns\SerializesFromConstructor;
use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppMessageFactory;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\NotificationType;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\InvalidNotificationDataException;

final readonly class MarketplaceProWhatsAppNotificationData implements NotificationData, WhatsAppCapable
{
    use SerializesFromConstructor {
        fromArray as private fromConstructorArray;
    }

    public function __construct(
        public string $reference,
        public ?int $demand_id,
        public ?int $demand_professional_id,
        public string $purpose,
        public WhatsAppMessage $message,
    ) {}

    public function notificationType(): NotificationType
    {
        return NotificationType::MarketplaceProWhatsAppNotification;
    }

    public function toWhatsApp(): WhatsAppMessage
    {
        return $this->message;
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        if (! is_array($data['message'] ?? null)) {
            throw new InvalidNotificationDataException(self::class.'::fromArray() is missing required key [message].');
        }

        return self::fromConstructorArray([...$data, 'message' => WhatsAppMessageFactory::fromArray($data['message'])]);
    }
}
