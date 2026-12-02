<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Data\Concerns;

use Deegitalbe\TrustupIoNotificationsContracts\Data\PushDelivery;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\PushCategory;

/** The phone keeps push data and FCM caps it at 4 KB: send the demand id, never the tokens. */
trait RendersDemandPush
{
    use RendersPush;

    /** The keys equal the mobile app's stableKey: one tray entry per kind and demand, one iOS thread per demand. */
    public function pushDelivery(): PushDelivery
    {
        return new PushDelivery(
            PushCategory::Demands,
            "{$this->notificationType()->value}:{$this->demand_id}",
            "demand:{$this->demand_id}",
        );
    }

    /** @return array<string, mixed> */
    protected function pushData(): array
    {
        return ['demand_id' => $this->demand_id];
    }
}
