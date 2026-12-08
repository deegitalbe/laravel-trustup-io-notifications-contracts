<?php

declare(strict_types=1);

use Deegitalbe\TrustupIoNotificationsContracts\Enums\NotificationChannel;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\NotificationType;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\Source;

it('source() returns the Source derived from the value prefix for every case, except the t360 payment plans that keep the tools prefix', function (NotificationType $type): void {
    $keepsToolsPrefixOnT360 = [
        NotificationType::ToolsPaymentPlanConfirmationNotification,
        NotificationType::ToolsPaymentPlanInstallmentDueNotification,
    ];

    expect(fn () => $type->source())->not->toThrow(Throwable::class);
    $expected = in_array($type, $keepsToolsPrefixOnT360, true) ? Source::T360->value : explode('.', $type->value)[0];
    expect($type->source()->value)->toBe($expected);
})->with(NotificationType::cases());

it('supportedChannels() returns a non-empty array of NotificationChannel instances for every case', function (NotificationType $type): void {
    $channels = $type->supportedChannels();
    expect($channels)->toBeArray()->not->toBeEmpty();
    foreach ($channels as $channel) {
        expect($channel)->toBeInstanceOf(NotificationChannel::class);
    }
})->with(NotificationType::cases());

it('supportedChannels() for ToolsTestNotification returns email, sms and push', function (): void {
    $channels = NotificationType::ToolsTestNotification->supportedChannels();
    expect($channels)
        ->toContain(NotificationChannel::Email)
        ->toContain(NotificationChannel::Sms)
        ->toContain(NotificationChannel::Push);
});

it('forSource(Tools) returns only tools.* types', function (): void {
    $types = NotificationType::forSource(Source::Tools);
    expect($types)->not->toBeEmpty();
    foreach ($types as $type) {
        expect($type->value)->toStartWith('tools.');
    }
});

it('forSource(Marketplace) returns only marketplace.* types', function (): void {
    $types = NotificationType::forSource(Source::Marketplace);
    expect($types)->not->toBeEmpty();
    foreach ($types as $type) {
        expect($type->value)->toStartWith('marketplace.');
    }
});

it('supportedChannels() for MarketplaceReviewRequestNotification returns only email', function (): void {
    $channels = NotificationType::MarketplaceReviewRequestNotification->supportedChannels();

    expect($channels)->toBe([NotificationChannel::Email]);
});

it('supportedChannels() for ToolsNewDemandNotification returns email and push', function (): void {
    $channels = NotificationType::ToolsNewDemandNotification->supportedChannels();

    expect($channels)->toBe([NotificationChannel::Email, NotificationChannel::Push]);
});

it('supportedChannels() for MarketplaceDemandTransmittedNotification returns email and push', function (): void {
    $channels = NotificationType::MarketplaceDemandTransmittedNotification->supportedChannels();

    expect($channels)->toBe([NotificationChannel::Email, NotificationChannel::Push]);
});

it('supportedChannels() for MarketplaceUserAssignmentNotification returns email and push', function (): void {
    $channels = NotificationType::MarketplaceUserAssignmentNotification->supportedChannels();

    expect($channels)->toBe([NotificationChannel::Email, NotificationChannel::Push]);
});

it('supportedChannels() for MarketplaceSatisfactionSurveyNotification returns only email', function (): void {
    $channels = NotificationType::MarketplaceSatisfactionSurveyNotification->supportedChannels();

    expect($channels)->toBe([NotificationChannel::Email]);
});

it('supportedChannels() for ToolsNewChatMessageForProfessionalNotification returns email and push', function (): void {
    $channels = NotificationType::ToolsNewChatMessageForProfessionalNotification->supportedChannels();

    expect($channels)->toBe([NotificationChannel::Email, NotificationChannel::Push]);
});

it('supportedChannels() for MarketplaceAssignationActivationNotification returns email and push', function (): void {
    $channels = NotificationType::MarketplaceAssignationActivationNotification->supportedChannels();

    expect($channels)->toBe([NotificationChannel::Email, NotificationChannel::Push]);
});

it('supportedChannels() for MarketplaceNewChatMessageForCustomerNotification returns email and push', function (): void {
    $channels = NotificationType::MarketplaceNewChatMessageForCustomerNotification->supportedChannels();

    expect($channels)->toBe([NotificationChannel::Email, NotificationChannel::Push]);
});

it('supportedChannels() for ToolsNewDemandForProfessionalNotification returns email and push', function (): void {
    $channels = NotificationType::ToolsNewDemandForProfessionalNotification->supportedChannels();

    expect($channels)->toBe([NotificationChannel::Email, NotificationChannel::Push]);
});

it('supportedChannels() for ToolsProResponseReminderNotification returns only email', function (): void {
    $channels = NotificationType::ToolsProResponseReminderNotification->supportedChannels();

    expect($channels)->toBe([NotificationChannel::Email]);
});

it('supportedChannels() for ToolsNewDemandForProfessionalFreemiumNotification returns only email', function (): void {
    $channels = NotificationType::ToolsNewDemandForProfessionalFreemiumNotification->supportedChannels();

    expect($channels)->toBe([NotificationChannel::Email]);
});

it('supportedChannels() for WhitelabelDemandReceivedNotification returns only email', function (): void {
    $channels = NotificationType::WhitelabelDemandReceivedNotification->supportedChannels();

    expect($channels)->toBe([NotificationChannel::Email]);
});

it('supportedChannels() for WhitelabelNewChatMessageNotification returns only email', function (): void {
    $channels = NotificationType::WhitelabelNewChatMessageNotification->supportedChannels();

    expect($channels)->toBe([NotificationChannel::Email]);
});

it('supportedChannels() for each V3 marketplace type returns only email', function (NotificationType $type): void {
    expect($type->supportedChannels())->toBe([NotificationChannel::Email]);
})->with([
    NotificationType::MarketplaceNewInterestedProsNotification,
    NotificationType::MarketplaceAssignedProsReminderNotification,
    NotificationType::MarketplacePlatformFeedbackNotification,
    NotificationType::MarketplacePlatformFeedbackReminderNotification,
    NotificationType::MarketplaceProfileReviewReminderNotification,
]);

it('supportedChannels() for each unpaid level type returns only email', function (NotificationType $type): void {
    expect($type->supportedChannels())->toBe([NotificationChannel::Email]);
})->with([
    NotificationType::ToolsUnpaidLevel1Notification,
    NotificationType::ToolsUnpaidLevel2Notification,
    NotificationType::ToolsUnpaidLevel3Notification,
    NotificationType::ToolsUnpaidLevel4Notification,
]);

it('supportedChannels() for MarketplaceDemandReceivedNotification returns email and push', function (): void {
    $channels = NotificationType::MarketplaceDemandReceivedNotification->supportedChannels();

    expect($channels)->toBe([NotificationChannel::Email, NotificationChannel::Push]);
});

it('supportedChannels() for MarketplaceUserReassignNotification returns email and push', function (): void {
    $channels = NotificationType::MarketplaceUserReassignNotification->supportedChannels();

    expect($channels)->toBe([NotificationChannel::Email, NotificationChannel::Push]);
});

it('supportedChannels() for MarketplaceProWhatsAppNotification returns only whatsapp', function (): void {
    expect(NotificationType::MarketplaceProWhatsAppNotification->supportedChannels())->toBe([NotificationChannel::WhatsApp]);
});
