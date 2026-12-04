<?php

declare(strict_types=1);

use Deegitalbe\TrustupIoNotificationsContracts\Contracts\EmailCapable;
use Deegitalbe\TrustupIoNotificationsContracts\Data\EmailSender;
use Deegitalbe\TrustupIoNotificationsContracts\Data\T360InboundDemoCancelledNotificationData;
use Deegitalbe\TrustupIoNotificationsContracts\Data\T360InboundDemoConfirmationNotificationData;
use Deegitalbe\TrustupIoNotificationsContracts\Data\T360InboundDemoReminderNotificationData;
use Deegitalbe\TrustupIoNotificationsContracts\Data\T360InboundDemoReminderSmsNotificationData;
use Deegitalbe\TrustupIoNotificationsContracts\Data\T360InboundDemoRescheduledNotificationData;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\EmailTemplateLocaleGranularity;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\NotificationChannel;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\NotificationType;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\SenderRole;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\Source;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\InvalidNotificationDataException;
use Deegitalbe\TrustupIoNotificationsContracts\Request\RequestPayload;

dataset('t360 inbound demo email types', [
    'confirmation' => [NotificationType::T360InboundDemoConfirmationNotification, T360InboundDemoConfirmationNotificationData::class, 't360.inbound-demo-confirmation.notification'],
    'rescheduled' => [NotificationType::T360InboundDemoRescheduledNotification, T360InboundDemoRescheduledNotificationData::class, 't360.inbound-demo-rescheduled.notification'],
    'cancelled' => [NotificationType::T360InboundDemoCancelledNotification, T360InboundDemoCancelledNotificationData::class, 't360.inbound-demo-cancelled.notification'],
    'reminder' => [NotificationType::T360InboundDemoReminderNotification, T360InboundDemoReminderNotificationData::class, 't360.inbound-demo-reminder.notification'],
]);

/** @return array<string, string> */
function t360InboundDemoEmailPayload(): array
{
    return [
        'demo_message_id' => 'message-uuid',
        'subject' => 'Votre démo Trustup Pro est confirmée',
        'html_body' => '<p>Bonjour <strong>Marie</strong> &amp; à bientôt</p>',
        'text_body' => "Bonjour Marie & à bientôt\n",
    ];
}

/**
 * @param  array<string, mixed>  $recipient
 * @param  array<string, mixed>  $data
 * @param  list<string>  $channels
 * @return array<string, mixed>
 */
function t360InboundDemoRequest(NotificationType $type, array $recipient, array $data, array $channels): array
{
    return [
        'type' => $type->value,
        'recipient' => ['identified' => false, 'device_tokens' => [], 'locale' => 'de-BE', 'source' => 't360', ...$recipient],
        'data' => $data,
        'channels' => $channels,
    ];
}

it('keeps the type values 360 publishes', function (NotificationType $type, string $class, string $value): void {
    expect($type->value)->toBe($value)
        ->and($type->dataClass())->toBe($class)
        ->and($type->supportedChannels())->toBe([NotificationChannel::Email]);
})->with('t360 inbound demo email types');

it('builds the inbound demo email data class of its type from a request, values unchanged', function (NotificationType $type, string $class): void {
    $request = t360InboundDemoRequest($type, ['email' => 'marie@example.test', 'phone' => null], t360InboundDemoEmailPayload(), ['email']);
    $payload = RequestPayload::fromArray($request);

    expect($payload->data)->toBeInstanceOf($class)
        ->and($payload->data->notificationType())->toBe($type)
        ->and($payload->data->toArray())->toBe(t360InboundDemoEmailPayload());
})->with('t360 inbound demo email types');

it('refuses an inbound demo email request missing a required field', function (NotificationType $type, string $class, string $value, string $key): void {
    $data = t360InboundDemoEmailPayload();
    unset($data[$key]);

    expect(fn () => RequestPayload::fromArray(t360InboundDemoRequest($type, ['email' => 'marie@example.test', 'phone' => null], $data, ['email'])))
        ->toThrow(InvalidNotificationDataException::class);
})->with('t360 inbound demo email types')->with(['demo_message_id', 'subject', 'html_body', 'text_body']);

it('uses its own generic template, per language, sent by the onboarding role as Trustup Pro', function (NotificationType $type, string $class): void {
    $data = new $class(...t360InboundDemoEmailPayload());

    expect($data->emailTemplate())->toBe('t360-inbound-demo-notification')
        ->and($data->emailTemplateLocaleGranularity())->toBe(EmailTemplateLocaleGranularity::Language)
        ->and($data->emailSender())->toEqual(new EmailSender(SenderRole::Onboarding, 'Trustup Pro'))
        ->and($data->toEmail()->variables)->toBe(t360InboundDemoEmailPayload());
})->with('t360 inbound demo email types');

it('belongs to the t360 source', function (NotificationType $type): void {
    expect($type->source())->toBe(Source::T360)
        ->and(NotificationType::forSource(Source::T360))->toContain($type);
})->with('t360 inbound demo email types')->with([NotificationType::T360InboundDemoReminderSmsNotification]);

it('declares the SMS reminder as an SMS only t360 type', function (): void {
    $type = NotificationType::T360InboundDemoReminderSmsNotification;

    expect($type->value)->toBe('t360.inbound-demo-reminder-sms.notification')
        ->and($type->dataClass())->toBe(T360InboundDemoReminderSmsNotificationData::class)
        ->and($type->supportedChannels())->toBe([NotificationChannel::Sms])
        ->and(is_a($type->dataClass(), EmailCapable::class, true))->toBeFalse();
});

it('builds the SMS reminder from a request addressed to a phone number', function (): void {
    $data = ['demo_message_id' => 'message-uuid', 'text_body' => 'Rappel : votre démo Trustup Pro est demain à 10:00.'];
    $request = t360InboundDemoRequest(NotificationType::T360InboundDemoReminderSmsNotification, ['email' => null, 'phone' => '+32470000000'], $data, ['sms']);

    $payload = RequestPayload::fromArray($request);

    expect($payload->data)->toBeInstanceOf(T360InboundDemoReminderSmsNotificationData::class)
        ->and($payload->data->toArray())->toBe($data);
});

it('sends the text 360 wrote as the SMS body, without translating it', function (): void {
    $data = new T360InboundDemoReminderSmsNotificationData('message-uuid', 'Herinnering: uw Trustup Pro demo is morgen om 10:00.');

    expect($data->toSms()->body)->toBe('Herinnering: uw Trustup Pro demo is morgen om 10:00.');
});

it('refuses an SMS reminder with an empty text', function (): void {
    expect(fn () => new T360InboundDemoReminderSmsNotificationData('message-uuid', '')->toSms())
        ->toThrow(InvalidNotificationDataException::class);
});

it('refuses an SMS reminder request missing a required field', function (string $key): void {
    $data = ['demo_message_id' => 'message-uuid', 'text_body' => 'Rappel'];
    unset($data[$key]);

    expect(fn () => RequestPayload::fromArray(t360InboundDemoRequest(NotificationType::T360InboundDemoReminderSmsNotification, ['email' => null, 'phone' => '+32470000000'], $data, ['sms'])))
        ->toThrow(InvalidNotificationDataException::class);
})->with(['demo_message_id', 'text_body']);
