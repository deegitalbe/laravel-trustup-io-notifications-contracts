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

final readonly class MarketplaceUserReassignNotificationData implements EmailCapable, NotificationData, PushCapable
{
    use RendersDemandPush;
    use RendersEmail;
    use SerializesFromConstructor;

    public function __construct(
        public string $base_url,
        public int $demand_id,
        public ?string $claim_token = null,
        public ?string $workfield_label = null,
        public ?string $city = null,
        public ?string $demand_type = null,
        public ?string $pro_name = null,
        public ?string $conversation_url = null,
        public ?string $demand_description = null,
        public ?string $demand_cancel_url = null,
        public ?string $demand_illustration_url = null,
        public ?bool $is_direct = null,
        public ?string $preview_token = null,
    ) {}

    public function notificationType(): NotificationType
    {
        return NotificationType::MarketplaceUserReassignNotification;
    }
}
