<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Inbound;

use Deegitalbe\TrustupIoNotificationsContracts\Contracts\Serializable;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\NotificationChannel;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\Source;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\InvalidEnvelopeException;

final readonly class InboundPayload implements Serializable
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        public Source $source,
        public NotificationChannel $channel,
        public string $providerMessageId,
        public string $from,
        public string $receivedAt,
        public ?string $profileName,
        public ?InboundReplyReference $inReplyTo,
        public array $raw,
    ) {}

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'source' => $this->source->value,
            'channel' => $this->channel->value,
            'provider_message_id' => $this->providerMessageId,
            'from' => $this->from,
            'received_at' => $this->receivedAt,
            'profile_name' => $this->profileName,
            'in_reply_to' => $this->inReplyTo?->toArray(),
            'raw' => $this->raw,
        ];
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        $channel = NotificationChannel::tryFrom((string) ($data['channel'] ?? ''));

        if ($channel === null) {
            throw new InvalidEnvelopeException("Invalid notification channel [{$data['channel']}].");
        }

        $source = Source::tryFrom((string) ($data['source'] ?? ''));

        if ($source === null) {
            throw new InvalidEnvelopeException("Invalid notification source [{$data['source']}].");
        }

        return new self(
            source: $source,
            channel: $channel,
            providerMessageId: (string) $data['provider_message_id'],
            from: (string) $data['from'],
            receivedAt: (string) $data['received_at'],
            profileName: isset($data['profile_name']) ? (string) $data['profile_name'] : null,
            inReplyTo: isset($data['in_reply_to']) ? InboundReplyReference::fromArray((array) $data['in_reply_to']) : null,
            raw: (array) $data['raw'],
        );
    }
}
