<?php

declare(strict_types=1);

use Deegitalbe\TrustupIoNotificationsContracts\Data\MarketplaceNewChatMessageForCustomerNotificationData;
use Deegitalbe\TrustupIoNotificationsContracts\Data\PushDelivery;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\NotificationType;
use Deegitalbe\TrustupIoNotificationsContracts\Enums\PushCategory;
use Deegitalbe\TrustupIoNotificationsContracts\Exceptions\InvalidNotificationDataException;

it('builds MarketplaceNewChatMessageForCustomerNotificationData from its fields', function (): void {
    $data = new MarketplaceNewChatMessageForCustomerNotificationData(
        base_url: 'https://example.test',
        demand_id: 4321,
        claim_token: 'tok_9f3ba71c',
        cometchat_group_guid: 'cg_1a2b3c',
        locale: 'fr',
    );

    expect($data->base_url)->toBe('https://example.test');
    expect($data->demand_id)->toBe(4321);
    expect($data->claim_token)->toBe('tok_9f3ba71c');
    expect($data->cometchat_group_guid)->toBe('cg_1a2b3c');
    expect($data->locale)->toBe('fr');
});

it('allows claim_token to be null by default', function (): void {
    $data = new MarketplaceNewChatMessageForCustomerNotificationData(
        base_url: 'https://example.test',
        demand_id: 4321,
        locale: 'fr',
    );

    expect($data->claim_token)->toBeNull();
});

it('allows cometchat_group_guid to be null by default', function (): void {
    $data = new MarketplaceNewChatMessageForCustomerNotificationData(
        base_url: 'https://example.test',
        demand_id: 4321,
        locale: 'fr',
    );

    expect($data->cometchat_group_guid)->toBeNull();
});

it('carries every field in the serialized payload', function (): void {
    $data = new MarketplaceNewChatMessageForCustomerNotificationData(
        base_url: 'https://example.test',
        demand_id: 4321,
        claim_token: 'tok_9f3ba71c',
        cometchat_group_guid: 'cg_1a2b3c',
        locale: 'fr',
    );

    expect($data->toArray())
        ->toHaveKey('base_url', 'https://example.test')
        ->toHaveKey('demand_id', 4321)
        ->toHaveKey('claim_token', 'tok_9f3ba71c')
        ->toHaveKey('cometchat_group_guid', 'cg_1a2b3c')
        ->toHaveKey('locale', 'fr');
});

it('does not include legacy_conversation_id in the serialized payload', function (): void {
    $data = new MarketplaceNewChatMessageForCustomerNotificationData(
        base_url: 'https://example.test',
        demand_id: 4321,
        claim_token: 'tok_9f3ba71c',
        locale: 'fr',
    );

    expect($data->toArray())->not->toHaveKey('legacy_conversation_id');
});

it('round-trips MarketplaceNewChatMessageForCustomerNotificationData via toArray and fromArray', function (): void {
    $original = new MarketplaceNewChatMessageForCustomerNotificationData(
        base_url: 'https://example.test',
        demand_id: 4321,
        claim_token: 'tok_9f3ba71c',
        cometchat_group_guid: 'cg_1a2b3c',
        locale: 'fr',
    );

    $restored = MarketplaceNewChatMessageForCustomerNotificationData::fromArray($original->toArray());

    expect($restored->base_url)->toBe($original->base_url);
    expect($restored->demand_id)->toBe($original->demand_id);
    expect($restored->claim_token)->toBe($original->claim_token);
    expect($restored->cometchat_group_guid)->toBe($original->cometchat_group_guid);
    expect($restored->locale)->toBe($original->locale);
});

it('keeps demand_id an integer across a real JSON round-trip', function (): void {
    $original = new MarketplaceNewChatMessageForCustomerNotificationData(
        base_url: 'https://example.test',
        demand_id: 4321,
        claim_token: 'tok_9f3ba71c',
        locale: 'fr',
    );

    $decoded = json_decode(json_encode($original->toArray()), true);
    $restored = MarketplaceNewChatMessageForCustomerNotificationData::fromArray($decoded);

    expect($restored->demand_id)->toBe(4321);
});

it('rejects a demand_id that arrives as a numeric string rather than coercing it', function (): void {
    expect(fn () => MarketplaceNewChatMessageForCustomerNotificationData::fromArray([
        'base_url' => 'https://example.test',
        'demand_id' => '4321',
        'claim_token' => 'tok_9f3ba71c',
        'locale' => 'fr',
    ]))->toThrow(TypeError::class);
});

it('defaults claim_token to null when missing from the payload', function (): void {
    $restored = MarketplaceNewChatMessageForCustomerNotificationData::fromArray([
        'base_url' => 'https://example.test',
        'demand_id' => 4321,
        'locale' => 'fr',
    ]);

    expect($restored->claim_token)->toBeNull();
});

it('defaults cometchat_group_guid to null when missing from the payload', function (): void {
    $restored = MarketplaceNewChatMessageForCustomerNotificationData::fromArray([
        'base_url' => 'https://example.test',
        'demand_id' => 4321,
        'locale' => 'fr',
    ]);

    expect($restored->cometchat_group_guid)->toBeNull();
});

it('rejects a payload missing the required locale key', function (): void {
    expect(fn () => MarketplaceNewChatMessageForCustomerNotificationData::fromArray([
        'base_url' => 'https://example.test',
        'demand_id' => 4321,
        'claim_token' => 'tok_9f3ba71c',
    ]))->toThrow(InvalidNotificationDataException::class);
});

it('ignores a legacy legacy_conversation_id key still present in an incoming payload', function (): void {
    $restored = MarketplaceNewChatMessageForCustomerNotificationData::fromArray([
        'base_url' => 'https://example.test',
        'demand_id' => 4321,
        'claim_token' => 'tok_9f3ba71c',
        'locale' => 'fr',
        'legacy_conversation_id' => '98765',
    ]);

    expect($restored->base_url)->toBe('https://example.test');
    expect($restored->demand_id)->toBe(4321);
    expect($restored->claim_token)->toBe('tok_9f3ba71c');
    expect(property_exists($restored, 'legacy_conversation_id'))->toBeFalse();
});

it('reports the marketplace new-chat-message-for-customer notification type', function (): void {
    $data = new MarketplaceNewChatMessageForCustomerNotificationData(
        base_url: 'https://example.test',
        demand_id: 4321,
        claim_token: 'tok_9f3ba71c',
        locale: 'fr',
    );

    expect($data->notificationType())->toBe(NotificationType::MarketplaceNewChatMessageForCustomerNotification);
});

it('carries preview_token to the email variables and tolerates older senders without it', function (): void {
    $data = new MarketplaceNewChatMessageForCustomerNotificationData(
        base_url: 'https://example.test',
        demand_id: 4321,
        locale: 'fr', claim_token: 'tok_9f3ba71c',
        preview_token: 'prv_4d2e8b10',
    );

    expect($data->preview_token)->toBe('prv_4d2e8b10');
    expect($data->toArray())->toHaveKey('preview_token', 'prv_4d2e8b10');
    expect($data->toEmail()->variables)->toHaveKey('preview_token', 'prv_4d2e8b10');
    expect(MarketplaceNewChatMessageForCustomerNotificationData::fromArray($data->toArray())->preview_token)->toBe('prv_4d2e8b10');

    $legacyPayload = $data->toArray();
    unset($legacyPayload['preview_token']);

    expect(MarketplaceNewChatMessageForCustomerNotificationData::fromArray($legacyPayload)->preview_token)->toBeNull();
});

it('carries conversation_url to the email variables and keeps it through a round trip', function (): void {
    $data = new MarketplaceNewChatMessageForCustomerNotificationData(
        base_url: 'https://example.test',
        demand_id: 4321,
        locale: 'fr',
        claim_token: 'tok_9f3ba71c',
        conversation_url: 'https://example.test/demands/4321/conversations/77?claim=tok_9f3ba71c',
    );

    expect($data->conversation_url)->toBe('https://example.test/demands/4321/conversations/77?claim=tok_9f3ba71c');
    expect($data->toArray())->toHaveKey('conversation_url', 'https://example.test/demands/4321/conversations/77?claim=tok_9f3ba71c');
    expect($data->toEmail()->variables)->toHaveKey('conversation_url', 'https://example.test/demands/4321/conversations/77?claim=tok_9f3ba71c');
    expect(MarketplaceNewChatMessageForCustomerNotificationData::fromArray($data->toArray())->conversation_url)
        ->toBe('https://example.test/demands/4321/conversations/77?claim=tok_9f3ba71c');
});

it('defaults conversation_url to null and keeps the other email variables when missing from the payload', function (): void {
    $restored = MarketplaceNewChatMessageForCustomerNotificationData::fromArray([
        'base_url' => 'https://example.test',
        'demand_id' => 4321,
        'locale' => 'fr',
        'claim_token' => 'tok_9f3ba71c',
        'preview_token' => 'prv_4d2e8b10',
    ]);

    expect($restored->conversation_url)->toBeNull();
    expect($restored->toEmail()->variables)
        ->toHaveKey('claim_token', 'tok_9f3ba71c')
        ->toHaveKey('preview_token', 'prv_4d2e8b10')
        ->toHaveKey('conversation_url', null);
});

it('pushes only the demand and conversation identifiers', function (): void {
    $data = new MarketplaceNewChatMessageForCustomerNotificationData(
        base_url: 'https://example.test',
        demand_id: 4321,
        locale: 'fr',
        claim_token: 'tok_9f3ba71c',
        cometchat_group_guid: 'cg_1a2b3c',
        preview_token: 'prv_4d2e8b10',
        rating_links: [['note' => 5, 'url' => 'https://example.test/rate/5']],
    );

    expect($data->toPush()->data)->toBe(['demand_id' => 4321, 'cometchat_group_guid' => 'cg_1a2b3c']);
});

it('pushes the demand identifier alone when there is no conversation identifier', function (): void {
    $data = new MarketplaceNewChatMessageForCustomerNotificationData(
        base_url: 'https://example.test',
        demand_id: 4321,
        locale: 'fr',
    );

    expect($data->toPush()->data)->toBe(['demand_id' => 4321]);
});

it('files the push under messages and keys it by conversation', function (): void {
    $data = new MarketplaceNewChatMessageForCustomerNotificationData(
        base_url: 'https://example.test',
        demand_id: 4321,
        locale: 'fr',
        cometchat_group_guid: 'cg_1a2b3c',
    );

    expect($data->pushDelivery())->toEqual(new PushDelivery(PushCategory::Messages, 'chat:cg_1a2b3c', 'chat:cg_1a2b3c'));
});

it('keys the push by demand when there is no conversation identifier', function (): void {
    $data = new MarketplaceNewChatMessageForCustomerNotificationData(
        base_url: 'https://example.test',
        demand_id: 4321,
        locale: 'fr',
    );

    expect($data->pushDelivery())->toEqual(new PushDelivery(PushCategory::Messages, 'chat:demand:4321', 'chat:demand:4321'));
});
