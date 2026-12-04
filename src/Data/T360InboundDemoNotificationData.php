<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Data;

use Deegitalbe\TrustupIoNotificationsContracts\Contracts\EmailCapable;
use Deegitalbe\TrustupIoNotificationsContracts\Contracts\NotificationData;
use Deegitalbe\TrustupIoNotificationsContracts\Data\Concerns\RendersEmail;
use Deegitalbe\TrustupIoNotificationsContracts\Data\Concerns\SerializesFromConstructor;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\SenderRole;

/**
 * Emails 360 sends to an inbound lead about a Trustup Pro demo. 360 renders the subject, HTML
 * and text; the generic Postmark template outputs them as is.
 */
abstract readonly class T360InboundDemoNotificationData implements EmailCapable, NotificationData
{
    use RendersEmail;
    use SerializesFromConstructor;

    public function __construct(
        public string $demo_message_id,
        public string $subject,
        public string $html_body,
        public string $text_body,
    ) {}

    public function emailTemplate(): string
    {
        return 't360-inbound-demo-notification';
    }

    public function emailSender(): EmailSender
    {
        return new EmailSender(SenderRole::Onboarding, 'Trustup Pro');
    }
}
