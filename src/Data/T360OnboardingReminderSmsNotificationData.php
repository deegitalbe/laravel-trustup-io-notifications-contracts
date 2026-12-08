<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Data;

use Deegitalbe\TrustupIoNotificationsContracts\Contracts\NotificationData;
use Deegitalbe\TrustupIoNotificationsContracts\Contracts\SmsCapable;
use Deegitalbe\TrustupIoNotificationsContracts\Data\Concerns\RendersSms;
use Deegitalbe\TrustupIoNotificationsContracts\Data\Concerns\SerializesFromConstructor;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\NotificationType;

/**
 * SMS reminder 360 sends to a Trustup Pro client before an onboarding call. 360 renders the text
 * in the client's language, so the body is sent as is, without a service-side translation.
 */
final readonly class T360OnboardingReminderSmsNotificationData implements NotificationData, SmsCapable
{
    use RendersSms;
    use SerializesFromConstructor;

    public function __construct(
        public string $onboarding_email_id,
        public string $text_body,
    ) {}

    public function notificationType(): NotificationType
    {
        return NotificationType::T360OnboardingReminderSmsNotification;
    }

    protected function smsBody(): string
    {
        return $this->text_body;
    }
}
