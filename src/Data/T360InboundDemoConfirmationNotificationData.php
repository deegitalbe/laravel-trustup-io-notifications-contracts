<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Data;

use Deegitalbe\TrustupIoNotificationsContracts\Enums\NotificationType;

final readonly class T360InboundDemoConfirmationNotificationData extends T360InboundDemoNotificationData
{
    public function notificationType(): NotificationType
    {
        return NotificationType::T360InboundDemoConfirmationNotification;
    }
}
