<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Contracts;

interface WhatsAppCapable
{
    public function toWhatsApp(): WhatsAppMessage;
}
