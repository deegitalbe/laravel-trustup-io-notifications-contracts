<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp;

use Deegitalbe\TrustupIoNotificationsContracts\Contracts\WhatsAppMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\WhatsAppMessageKind;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\InvalidNotificationDataException;

final readonly class WhatsAppButtonsMessage implements WhatsAppMessage
{
    private const int MAX_BODY_LENGTH = 1024;

    private const int MAX_BUTTONS = 3;

    /** @param list<WhatsAppReplyButton> $buttons */
    public function __construct(
        public string $body,
        public array $buttons,
    ) {
        if ($body === '' || mb_strlen($body) > self::MAX_BODY_LENGTH) {
            throw new InvalidNotificationDataException('A WhatsApp buttons body must hold 1 to 1024 characters.');
        }

        if ($buttons === [] || count($buttons) > self::MAX_BUTTONS) {
            throw new InvalidNotificationDataException('A WhatsApp buttons message holds 1 to 3 buttons.');
        }

        $titles = array_map(fn (WhatsAppReplyButton $button): string => $button->title, $buttons);

        if (count(array_unique($titles)) !== count($titles)) {
            throw new InvalidNotificationDataException('WhatsApp reply button titles must be unique.');
        }
    }

    public function kind(): WhatsAppMessageKind
    {
        return WhatsAppMessageKind::Buttons;
    }

    public function toCloudApiBody(): array
    {
        return [
            'type' => 'interactive',
            'interactive' => [
                'type' => 'button',
                'body' => ['text' => $this->body],
                'action' => [
                    'buttons' => array_map(
                        fn (WhatsAppReplyButton $button): array => [
                            'type' => 'reply',
                            'reply' => ['id' => $button->id, 'title' => $button->title],
                        ],
                        $this->buttons,
                    ),
                ],
            ],
        ];
    }

    public function toArray(): array
    {
        return [
            'kind' => $this->kind()->value,
            'body' => $this->body,
            'buttons' => array_map(fn (WhatsAppReplyButton $button): array => $button->toArray(), $this->buttons),
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            body: (string) ($data['body'] ?? ''),
            buttons: array_values(array_map(
                fn (mixed $button): WhatsAppReplyButton => WhatsAppReplyButton::fromArray((array) $button),
                (array) ($data['buttons'] ?? []),
            )),
        );
    }
}
