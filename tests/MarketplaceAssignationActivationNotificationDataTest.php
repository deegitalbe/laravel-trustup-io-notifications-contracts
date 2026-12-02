<?php

declare(strict_types=1);

use Deegitalbe\TrustupIoNotificationsContracts\Data\MarketplaceAssignationActivationNotificationData;
use Deegitalbe\TrustupIoNotificationsContracts\Data\PushDelivery;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\NotificationType;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\PushCategory;

it('builds MarketplaceAssignationActivationNotificationData from its fields', function (): void {
    $data = new MarketplaceAssignationActivationNotificationData(
        base_url: 'https://example.test',
        demand_id: 4321,
        claim_token: 'tok_9f3ba71c',
    );

    expect($data->base_url)->toBe('https://example.test');
    expect($data->demand_id)->toBe(4321);
    expect($data->claim_token)->toBe('tok_9f3ba71c');
});

it('allows claim_token to be null', function (): void {
    $data = new MarketplaceAssignationActivationNotificationData(
        base_url: 'https://example.test',
        demand_id: 4321,
        claim_token: null,
    );

    expect($data->claim_token)->toBeNull();
});

it('carries every field in the serialized payload', function (): void {
    $data = new MarketplaceAssignationActivationNotificationData(
        base_url: 'https://example.test',
        demand_id: 4321,
        claim_token: 'tok_9f3ba71c',
    );

    expect($data->toArray())
        ->toHaveKey('base_url', 'https://example.test')
        ->toHaveKey('demand_id', 4321)
        ->toHaveKey('claim_token', 'tok_9f3ba71c');
});

it('round-trips MarketplaceAssignationActivationNotificationData via toArray and fromArray', function (): void {
    $original = new MarketplaceAssignationActivationNotificationData(
        base_url: 'https://example.test',
        demand_id: 4321,
        claim_token: 'tok_9f3ba71c',
    );

    $restored = MarketplaceAssignationActivationNotificationData::fromArray($original->toArray());

    expect($restored->base_url)->toBe($original->base_url);
    expect($restored->demand_id)->toBe($original->demand_id);
    expect($restored->claim_token)->toBe($original->claim_token);
});

it('keeps demand_id an integer across a real JSON round-trip', function (): void {
    $original = new MarketplaceAssignationActivationNotificationData(
        base_url: 'https://example.test',
        demand_id: 4321,
        claim_token: 'tok_9f3ba71c',
    );

    $decoded = json_decode(json_encode($original->toArray()), true);
    $restored = MarketplaceAssignationActivationNotificationData::fromArray($decoded);

    expect($restored->demand_id)->toBe(4321);
});

it('rejects a demand_id that arrives as a numeric string rather than coercing it', function (): void {
    expect(fn () => MarketplaceAssignationActivationNotificationData::fromArray([
        'base_url' => 'https://example.test',
        'demand_id' => '4321',
        'claim_token' => 'tok_9f3ba71c',
    ]))->toThrow(TypeError::class);
});

it('defaults claim_token to null when missing from the fromArray payload', function (): void {
    $restored = MarketplaceAssignationActivationNotificationData::fromArray([
        'base_url' => 'https://example.test',
        'demand_id' => 4321,
    ]);

    expect($restored->claim_token)->toBeNull();
});

it('reports the marketplace assignation-activation notification type', function (): void {
    $data = new MarketplaceAssignationActivationNotificationData(
        base_url: 'https://example.test',
        demand_id: 4321,
        claim_token: 'tok_9f3ba71c',
    );

    expect($data->notificationType())->toBe(NotificationType::MarketplaceAssignationActivationNotification);
});

it('carries preview_token to the email variables and tolerates older senders without it', function (): void {
    $data = new MarketplaceAssignationActivationNotificationData(
        base_url: 'https://example.test',
        demand_id: 4321,
        claim_token: 'tok_9f3ba71c',
        preview_token: 'prv_4d2e8b10',
    );

    expect($data->preview_token)->toBe('prv_4d2e8b10');
    expect($data->toArray())->toHaveKey('preview_token', 'prv_4d2e8b10');
    expect($data->toEmail()->variables)->toHaveKey('preview_token', 'prv_4d2e8b10');
    expect(MarketplaceAssignationActivationNotificationData::fromArray($data->toArray())->preview_token)->toBe('prv_4d2e8b10');

    $legacyPayload = $data->toArray();
    unset($legacyPayload['preview_token']);

    expect(MarketplaceAssignationActivationNotificationData::fromArray($legacyPayload)->preview_token)->toBeNull();
});

it('pushes only the demand identifier', function (): void {
    $data = new MarketplaceAssignationActivationNotificationData(base_url: 'https://example.test', demand_id: 4321, claim_token: 'tok_9f3ba71c', preview_token: 'prv_4d2e8b10', pros: [['name' => 'Dupont', 'select_url' => 'https://example.test/select']]);

    expect($data->toPush()->data)->toBe(['demand_id' => 4321]);
});

it('files the push under demands and keys it by kind and demand', function (): void {
    $data = new MarketplaceAssignationActivationNotificationData(base_url: 'https://example.test', demand_id: 4321, pros: [['name' => 'Dupont', 'select_url' => 'https://example.test/select']]);

    expect($data->pushDelivery())->toEqual(new PushDelivery(PushCategory::Demands, 'marketplace.assignation-activation.notification:4321', 'demand:4321'));
});
