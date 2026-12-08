<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp;

use Deegitalbe\TrustupIoNotificationsContracts\Contracts\WhatsAppMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\WhatsAppMessageKind;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\InvalidNotificationDataException;

final readonly class WhatsAppTemplateMessage implements WhatsAppMessage
{
    private const int MAX_BUTTONS = 10;

    private const int MAX_URL_BUTTONS = 2;

    /**
     * @param  list<string>  $body_parameters
     * @param  list<WhatsAppTemplateButton>  $buttons  position = button index in the template
     */
    public function __construct(
        public string $name,
        public string $language,
        public ?string $header_image_url = null,
        public array $body_parameters = [],
        public array $buttons = [],
    ) {
        if ($name === '' || $language === '') {
            throw new InvalidNotificationDataException('A WhatsApp template needs a name and a language.');
        }

        if (count($buttons) > self::MAX_BUTTONS) {
            throw new InvalidNotificationDataException('A WhatsApp template holds at most 10 buttons.');
        }

        $urlButtons = array_filter(
            $buttons,
            fn (WhatsAppTemplateButton $button): bool => $button->type === WhatsAppTemplateButton::TYPE_URL,
        );

        if (count($urlButtons) > self::MAX_URL_BUTTONS) {
            throw new InvalidNotificationDataException('A WhatsApp template holds at most 2 url buttons.');
        }
    }

    public function kind(): WhatsAppMessageKind
    {
        return WhatsAppMessageKind::Template;
    }

    public function toCloudApiBody(): array
    {
        $components = [];

        if ($this->header_image_url !== null) {
            $components[] = [
                'type' => 'header',
                'parameters' => [['type' => 'image', 'image' => ['link' => $this->header_image_url]]],
            ];
        }

        if ($this->body_parameters !== []) {
            $components[] = [
                'type' => 'body',
                'parameters' => array_map(
                    fn (string $text): array => ['type' => 'text', 'text' => $text],
                    $this->body_parameters,
                ),
            ];
        }

        foreach ($this->buttons as $index => $button) {
            $components[] = $button->type === WhatsAppTemplateButton::TYPE_QUICK_REPLY
                ? [
                    'type' => 'button',
                    'sub_type' => 'quick_reply',
                    'index' => (string) $index,
                    'parameters' => [['type' => 'payload', 'payload' => $button->payload]],
                ]
                : [
                    'type' => 'button',
                    'sub_type' => 'url',
                    'index' => (string) $index,
                    'parameters' => [['type' => 'text', 'text' => $button->url_suffix]],
                ];
        }

        return [
            'type' => 'template',
            'template' => array_filter(
                [
                    'name' => $this->name,
                    'language' => ['code' => $this->language],
                    'components' => $components,
                ],
                fn (mixed $value): bool => $value !== [],
            ),
        ];
    }

    public function toArray(): array
    {
        return [
            'kind' => $this->kind()->value,
            'name' => $this->name,
            'language' => $this->language,
            'header_image_url' => $this->header_image_url,
            'body_parameters' => $this->body_parameters,
            'buttons' => array_map(fn (WhatsAppTemplateButton $button): array => $button->toArray(), $this->buttons),
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
            language: (string) ($data['language'] ?? ''),
            header_image_url: isset($data['header_image_url']) ? (string) $data['header_image_url'] : null,
            body_parameters: array_values(array_map(
                fn (mixed $parameter): string => (string) $parameter,
                (array) ($data['body_parameters'] ?? []),
            )),
            buttons: array_values(array_map(
                fn (mixed $button): WhatsAppTemplateButton => WhatsAppTemplateButton::fromArray((array) $button),
                (array) ($data['buttons'] ?? []),
            )),
        );
    }
}
