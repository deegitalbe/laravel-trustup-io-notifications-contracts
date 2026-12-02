<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Data;

use Deegitalbe\TrustupIoNotificationsContracts\Contracts\EmailCapable;
use Deegitalbe\TrustupIoNotificationsContracts\Contracts\NotificationData;
use Deegitalbe\TrustupIoNotificationsContracts\Contracts\PushCapable;
use Deegitalbe\TrustupIoNotificationsContracts\Data\Concerns\RendersEmail;
use Deegitalbe\TrustupIoNotificationsContracts\Data\Concerns\RendersPush;
use Deegitalbe\TrustupIoNotificationsContracts\Data\Concerns\SerializesFromConstructor;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\NotificationType;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\PushCategory;

final readonly class MarketplaceNewChatMessageForCustomerNotificationData implements EmailCapable, NotificationData, PushCapable
{
    use RendersEmail;
    use RendersPush;
    use SerializesFromConstructor;

    /**
     * @param  array<int, array{note: int, url: string}>|null  $rating_links
     */
    public function __construct(
        public string $base_url,
        public int $demand_id,
        public string $locale,
        public ?string $claim_token = null,
        public ?string $cometchat_group_guid = null,
        public ?string $pro_name = null,
        public ?string $pro_logo = null,
        public ?string $pro_trust_score = null,
        public ?string $pro_trust_score_label = null,
        public ?string $workfield_label = null,
        public ?string $city = null,
        public ?string $demand_description = null,
        public ?string $demand_cancel_url = null,
        public ?string $demand_illustration_url = null,
        public ?array $rating_links = null,
        public ?string $preview_token = null,
        public ?string $conversation_url = null,
    ) {}

    public function notificationType(): NotificationType
    {
        return NotificationType::MarketplaceNewChatMessageForCustomerNotification;
    }

    /**
     * The keys equal the mobile app's stableKey, so a new message replaces the previous
     * one of the same conversation in the tray and iOS groups them.
     */
    public function pushDelivery(): PushDelivery
    {
        $conversationKey = $this->cometchat_group_guid !== null
            ? "chat:{$this->cometchat_group_guid}"
            : "chat:demand:{$this->demand_id}";

        return new PushDelivery(PushCategory::Messages, $conversationKey, $conversationKey);
    }

    /**
     * Push data stays on the device and FCM caps it at 4 KB, so only the identifiers
     * the app reads are sent. A null guid is dropped, it would become the string "null".
     *
     * @return array<string, mixed>
     */
    protected function pushData(): array
    {
        return array_filter(
            ['demand_id' => $this->demand_id, 'cometchat_group_guid' => $this->cometchat_group_guid],
            fn (mixed $value): bool => $value !== null,
        );
    }
}
