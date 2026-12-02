<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Data;

use Deegitalbe\TrustupIoNotificationsContracts\Contracts\EmailCapable;
use Deegitalbe\TrustupIoNotificationsContracts\Contracts\NotificationData;
use Deegitalbe\TrustupIoNotificationsContracts\Contracts\PushCapable;
use Deegitalbe\TrustupIoNotificationsContracts\Data\Concerns\RendersDemandPush;
use Deegitalbe\TrustupIoNotificationsContracts\Data\Concerns\RendersEmail;
use Deegitalbe\TrustupIoNotificationsContracts\Data\Concerns\SerializesFromConstructor;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\NotificationType;

final readonly class MarketplaceDemandTransmittedNotificationData implements EmailCapable, NotificationData, PushCapable
{
    use RendersDemandPush;
    use RendersEmail;
    use SerializesFromConstructor;

    public function __construct(
        public string $base_url,
        public string $first_name,
        public string $pro_name,
        public int $demand_id,
        public string $claim_token,
        public ?string $preview_token = null,
    ) {}

    public function notificationType(): NotificationType
    {
        return NotificationType::MarketplaceDemandTransmittedNotification;
    }
}
