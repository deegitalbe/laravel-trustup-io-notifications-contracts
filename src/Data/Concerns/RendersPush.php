<?php

declare(strict_types=1);

namespace Deegitalbe\TrustupIoNotificationsContracts\Data\Concerns;

use Deegitalbe\TrustupIoNotificationsContracts\Data\PushContent;
use Deegitalbe\TrustupIoNotificationsContracts\Data\PushDelivery;

/** Push has no provider-side template, so title and body are translated service-side via __(). */
trait RendersPush
{
    public function toPush(): PushContent
    {
        return new PushContent($this->pushTitle(), $this->pushBody(), $this->pushData());
    }

    public function pushDelivery(): PushDelivery
    {
        return new PushDelivery;
    }

    protected function pushTitle(): string
    {
        return (string) __("{$this->pushTranslationKey()}.title", $this->pushTitleTranslationParams());
    }

    protected function pushBody(): string
    {
        return (string) __("{$this->pushTranslationKey()}.body", $this->pushBodyTranslationParams());
    }

    /** @return array<string, mixed> */
    protected function pushData(): array
    {
        return $this->toArray();
    }

    protected function pushTranslationKey(): string
    {
        return "notifications.{$this->notificationType()->slug()}.push";
    }

    /** @return array<string, mixed> */
    protected function pushTitleTranslationParams(): array
    {
        return $this->pushPlaceholders();
    }

    /** @return array<string, mixed> */
    protected function pushBodyTranslationParams(): array
    {
        return $this->pushPlaceholders();
    }

    /** @return array<string, mixed> */
    private function pushPlaceholders(): array
    {
        return array_filter($this->toArray(), fn (mixed $value): bool => ! is_array($value));
    }
}
