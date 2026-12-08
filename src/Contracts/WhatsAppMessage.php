<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Contracts;

use Deegitalbe\TrustupIoNotificationsContracts\Enums\WhatsAppMessageKind;

interface WhatsAppMessage extends Serializable
{
    public function kind(): WhatsAppMessageKind;

    /**
     * The Cloud API request body without `messaging_product`, `recipient_type` and `to`.
     *
     * @return array<string, mixed>
     */
    public function toCloudApiBody(): array;
}
