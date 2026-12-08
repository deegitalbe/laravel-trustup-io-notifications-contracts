<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Enums;

use Deegitalbe\TrustupIoNotificationsContracts\Contracts\WhatsAppMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppButtonsMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppCtaUrlMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppListMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppReactionMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppTemplateMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp\WhatsAppTextMessage;
use LogicException;

enum WhatsAppMessageKind: string
{
    case Template = 'template';
    case Text = 'text';
    case Buttons = 'buttons';
    case List = 'list';
    case CtaUrl = 'cta_url';
    case Reaction = 'reaction';

    /** @return class-string<WhatsAppMessage> */
    public function messageClass(): string
    {
        return match ($this) {
            self::Template => WhatsAppTemplateMessage::class,
            self::Text => WhatsAppTextMessage::class,
            self::Buttons => WhatsAppButtonsMessage::class,
            self::List => WhatsAppListMessage::class,
            self::CtaUrl => WhatsAppCtaUrlMessage::class,
            self::Reaction => WhatsAppReactionMessage::class,
            default => throw new LogicException("WhatsAppMessageKind [{$this->value}] has no messageClass mapping."), // @phpstan-ignore-line
        };
    }
}
