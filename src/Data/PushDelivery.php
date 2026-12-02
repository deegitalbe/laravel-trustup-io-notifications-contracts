<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Data;

use Deegitalbe\TrustupIoNotificationsContracts\Enums\PushCategory;

final readonly class PushDelivery
{
    public function __construct(
        public PushCategory $category = PushCategory::Default,
        public ?string $replaceKey = null,
        public ?string $groupKey = null,
    ) {}
}
