<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Contracts;

use Deegitalbe\TrustupIoNotificationsContracts\Data\PushContent;
use Deegitalbe\TrustupIoNotificationsContracts\Data\PushDelivery;

interface PushCapable
{
    public function toPush(): PushContent;

    public function pushDelivery(): PushDelivery;
}
