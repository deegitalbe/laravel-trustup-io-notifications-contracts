<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Data\WhatsApp;

use Deegitalbe\TrustupIoNotificationsContracts\Contracts\WhatsAppMessage;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\WhatsAppMessageKind;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\InvalidNotificationDataException;

final readonly class WhatsAppListMessage implements WhatsAppMessage
{
    private const int MAX_BODY_LENGTH = 4096;

    private const int MAX_BUTTON_LABEL_LENGTH = 20;

    private const int MAX_SECTION_TITLE_LENGTH = 24;

    private const int MAX_ROWS = 10;

    /** @param list<WhatsAppListRow> $rows */
    public function __construct(
        public string $body,
        public string $button_label,
        public array $rows,
        public ?string $section_title = null,
    ) {
        if ($body === '' || mb_strlen($body) > self::MAX_BODY_LENGTH) {
            throw new InvalidNotificationDataException('A WhatsApp list body must hold 1 to 4096 characters.');
        }

        if ($button_label === '' || mb_strlen($button_label) > self::MAX_BUTTON_LABEL_LENGTH) {
            throw new InvalidNotificationDataException('A WhatsApp list button label must hold 1 to 20 characters.');
        }

        if ($section_title !== null && mb_strlen($section_title) > self::MAX_SECTION_TITLE_LENGTH) {
            throw new InvalidNotificationDataException('A WhatsApp list section title holds at most 24 characters.');
        }

        if ($rows === [] || count($rows) > self::MAX_ROWS) {
            throw new InvalidNotificationDataException('A WhatsApp list message holds 1 to 10 rows.');
        }
    }

    public function kind(): WhatsAppMessageKind
    {
        return WhatsAppMessageKind::List;
    }

    public function toCloudApiBody(): array
    {
        return [
            'type' => 'interactive',
            'interactive' => [
                'type' => 'list',
                'body' => ['text' => $this->body],
                'action' => [
                    'button' => $this->button_label,
                    'sections' => [$this->sectionBody()],
                ],
            ],
        ];
    }

    /** @return array<string, mixed> */
    private function sectionBody(): array
    {
        return array_filter(
            [
                'title' => $this->section_title,
                'rows' => array_map(fn (WhatsAppListRow $row): array => $row->toCloudApiBody(), $this->rows),
            ],
            fn (mixed $value): bool => $value !== null,
        );
    }

    public function toArray(): array
    {
        return [
            'kind' => $this->kind()->value,
            'body' => $this->body,
            'button_label' => $this->button_label,
            'rows' => array_map(fn (WhatsAppListRow $row): array => $row->toArray(), $this->rows),
            'section_title' => $this->section_title,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            body: (string) ($data['body'] ?? ''),
            button_label: (string) ($data['button_label'] ?? ''),
            rows: array_values(array_map(
                fn (mixed $row): WhatsAppListRow => WhatsAppListRow::fromArray((array) $row),
                (array) ($data['rows'] ?? []),
            )),
            section_title: isset($data['section_title']) ? (string) $data['section_title'] : null,
        );
    }
}
