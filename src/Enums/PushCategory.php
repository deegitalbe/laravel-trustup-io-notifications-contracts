<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Enums;

/**
 * Which notification category a push belongs to. The contract only names the
 * category; each consuming app maps it to its own Android channel in its own
 * configuration.
 */
enum PushCategory: string
{
    case Default = 'default';
    case Messages = 'messages';
    case Demands = 'demands';
}
