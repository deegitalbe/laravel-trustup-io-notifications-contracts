# @deegitalbe/laravel-trustup-io-notifications-contracts

## 3.23.0

### Minor Changes

- 7978515: Send the SMS reminder 360 writes before a Trustup Pro onboarding call
  
  - Add the SMS only `t360.onboarding-reminder-sms.notification` type: `onboarding_email_id` and `text_body`, sent as is on the `t360` Vonage application, with no service-side translation. `onboarding_email_id` comes back in the status and engagement data, like the onboarding emails.
  <!-- release-note: impact=product-visible linear=TDD-8366 -->

## 3.22.0

### Minor Changes

- 64b376e: Pros receive marketplace notifications on WhatsApp and their answers reach the marketplace
  
  - Send template, text, buttons, list, link button and reaction messages through the Meta Cloud API, and report each one as sent with WhatsApp's message reference or as failed with WhatsApp's error code and explanation.
  - Retry timeouts, 429s, 5xx and WhatsApp's overloaded codes up to 5 times before reporting a send as failed.
  - Answer Meta's address verification on GET /api/webhooks/whatsapp/{source} and refuse notifications without a valid signature with a 401.
  - Turn WhatsApp delivered, read and failed news into Delivered, Opened and Undeliverable events on the original message.
  - Publish every message a pro writes back on the new notifications.inbound topic, with the original notification attached when it answers a known send, and let an app that owns a WhatsApp number react to it through the trustup-io-notifications:consume-inbound command and the TrustupIoNotificationInboundReceived event.
  <!-- release-note: impact=product-visible linear=TDD-8318 -->

## 3.21.0

### Minor Changes

- ba0dd46: Send the inbound demo emails and SMS reminder 360 writes for Trustup Pro leads
  
  - Add the four `t360.inbound-demo-*.notification` email types (confirmation, rescheduled, cancelled, reminder): `demo_message_id`, `subject`, `html_body` and `text_body`, rendered by 360, sent through the generic pass-through template `t360-inbound-demo-notification-{fr,nl,de,en}` by the onboarding role under the name Trustup Pro.
  - Add the SMS only `t360.inbound-demo-reminder-sms.notification` type: `demo_message_id` and `text_body`, sent as is, with no service-side translation.
  - Open the SMS channel for the `t360` source on its own Vonage application (`T360_VONAGE_*`, sender `TrustupPro` by default) and its signed Vonage status webhook.
  <!-- release-note: impact=product-visible linear=TDD-8171 -->

## 3.20.0

### Minor Changes

- b374bde: Push the marketplace customer notifications the mobile app routes
  
  - Push the six marketplace customer notifications (demand received, demand transmitted, user reassign, assignation activation, user assignment, new chat message) to every live device of the customer, carrying only `demand_id` (plus `cometchat_group_guid` for chat) and no list placeholders in title or body. A customer without a device keeps email only.
  - Add `PushCapable::pushDelivery()` with `PushDelivery` and `PushCategory`: chat goes under Messages and demand notifications under Requests, each replacing the previous push for the same conversation or demand and grouped on iOS. `RendersPush` defaults to no category, so Tools pushes are unchanged. Classes implementing `PushCapable` without `RendersPush` must add the method.
  - Send categorised pushes at Android high priority on the channel set in `notifications.push.sources.<source>.categories`, and report a category with no configured channel while delivering on the default channel.
  - Refuse a push source with empty credentials before calling Firebase, leaving the email unaffected.
  - Review bump if necessary: the new `PushCapable` method breaks implementers that do not use `RendersPush`.
  <!-- release-note: impact=product-visible linear=TDD-5586 -->

## 3.19.0

### Minor Changes

- 2a4f47a: Add the 8 trustup-360 email notifications and attachments to the contract
  
  - Accept an optional `attachments` list on every request, each with a name, a type and base64 content validated on construction
  - Accept 6 onboarding notification types and 2 payment plan types (confirmation, installment due) from the new `t360` source
  - Add the `onboarding` sender role, sending from the "Trustup Onboarding" address read from the `t360` config
  - Accept Postmark webhooks for the `t360` source, answering 401 without credentials
  - Return the Postmark message id (`provider_message_id`) on statuses and engagements, and the readable bounce text (`failure_detail`, 1000 characters at most) on bounced statuses
  - Leave `html_body` and `text_body` out of the request data echoed on statuses and engagements
  - Ship reference JSON messages (status sent, status bounced, engagement clicked) in `golden/`
  <!-- release-note: impact=internal linear=TDD-7610 -->
- 178aec8: Let a source choose the sender and reply-to of its emails
  
  - Accept an optional `sender` on a request (address, name, reply-to), refused at decoding when an address is malformed
  - Send from that address and name, with that reply-to, when their domains are allowed for the source (`*_POSTMARK_ALLOWED_SENDER_DOMAINS`)
  - End the send in `error` with `sender_not_allowed` and a readable `failure_detail` when a domain is not allowed, without falling back to the default sender
  - Add `GET /api/senders/{source}`, behind the server authorization, returning the allowed domains and the default sender
  <!-- release-note: impact=internal linear=TDD-7660 -->

### Patch Changes

- d80602f: Send trustup-360 emails with their attachments on the t360 Postmark server
  
  - Hand every request attachment to Postmark: plain files, and inline images through their `cid:` ContentID
  - Turn every Postmark event of the `t360` source (delivery, bounce, spam complaint, open, click) into a status or engagement for trustup-360
  - Version the generic `t360-onboarding-notification-{fr,nl,de,en}` template, with no layout, that outputs the subject, HTML and text written by trustup-360
  <!-- release-note: impact=internal linear=TDD-7611 -->

## 3.18.0

### Minor Changes

- 03dfad7: Carry the conversation address in the customer new-message data
  
  - Accept an optional `conversation_url` (`?string`, last constructor argument after `preview_token`, null when absent) on `MarketplaceNewChatMessageForCustomerNotificationData` and `WhitelabelNewChatMessageNotificationData`.
  - Expose `conversation_url` unchanged in the Postmark template model, so the email button can open the requester's conversation with the pro who wrote.
  - Keep senders on an older contracts version working, with `conversation_url` null and every other email value unchanged.
  <!-- release-note: impact=internal linear=TDD-7641 -->

## 3.17.0

### Minor Changes

- ecdeb05: Carry the preview token in the customer notification data (TDD-7233)

  - Add an optional `preview_token` (`?string`, last constructor argument, null when absent) to the customer data classes that carry `claim_token`: `MarketplaceAssignationActivation`, `MarketplaceAssignedProsReminder`, `MarketplaceDemandReceived`, `MarketplaceDemandTransmitted`, `MarketplaceNewChatMessageForCustomer`, `MarketplaceNewInterestedPros`, `MarketplaceUnclaimedDemandReminder`, `MarketplaceUserAssignment`, `MarketplaceUserReassign`, `WhitelabelDemandReceived` and `WhitelabelNewChatMessage`.
  - The token is the encrypted preview token, same form as `claim_token`. It reaches the Postmark template model as `preview_token`. Senders on an older contracts version keep working.
  <!-- release-note: impact=internal linear=TDD-7233 -->

## 3.16.0

### Minor Changes

- 0fd230b: Add the unpaid level notifications

  - Add `NotificationType::ToolsUnpaidLevel1Notification` to `ToolsUnpaidLevel4Notification` (`tools.unpaid-level-1.notification` to `tools.unpaid-level-4.notification`), bound to the tools source and email as their only supported channel. One type per level, so each level renders its own Postmark template, picked by full recipient locale (`tools-unpaid-level-1-notification-fr-BE`) because the copy differs per country.
  - Add `ToolsUnpaidLevel1NotificationData` to `ToolsUnpaidLevel4NotificationData`, sharing the abstract `ToolsUnpaidLevelNotificationData` payload (`statement_date`, `payment_due_date`, `invoices` with `number`, `amount` and `date`, `total`, `beneficiary`, `iban`, `bic`, `communication`, `qr_code_url`, `invoices_url`). Amounts and dates arrive formatted, since Postmark templates cannot format or compute them; `bic` is null when unknown.
  - Add `EmailCapable::emailSender()`, returning an `EmailSender` (a `SenderRole` plus an optional display name). `RendersEmail` defaults it to `SenderRole::Default` with no name; the consuming app maps each role to a verified address per source and region. The unpaid level notifications use `SenderRole::CreditControl` under the name `TrustUp`.
  - Breaking, accepted in this minor: `EmailContent` keeps only `variables`. `EmailContent::$senderName` is removed, the whitelabel notifications now declare their `pro_name` through `emailSender()->name`, and any class implementing `EmailCapable` without `RendersEmail` must add `emailSender()`.
  <!-- release-note: impact=internal linear=TDD-6548 -->

## 3.15.0

### Minor Changes

- 8202a6d: Add the Profile review reminder notification

  - Add `NotificationType::MarketplaceProfileReviewReminderNotification` (`marketplace.profile-review-reminder.notification`), bound to the marketplace source and email as its only supported channel.
  - Add `MarketplaceProfileReviewReminderNotificationData` (`base_url`, `first_name`, `professional_id`, `professional_name`) as the payload for this notification. The profile is named in the payload because a tenant can own several.
  <!-- release-note: impact=internal linear=TDD-6125 -->

## 3.14.0

### Minor Changes

- fc11506: Add optional pro count, workfield, city and single professional keys to the Revamp V3 pro list emails

  - Accept nullable `professional_count`, `workfield_label`, `city` and `single_professional` as the last constructor parameters of `MarketplaceNewInterestedProsNotificationData` and `MarketplaceAssignedProsReminderNotificationData`.
  - Accept a nullable `single_professional` as the last constructor parameter of `MarketplaceUserAssignmentNotificationData`. It is true only when exactly one professional is selected, so a missing key keeps the plural wording in the templates.
  - Hand the new keys to the email template variables as received, so the templates can display them.
  - Keep existing senders and older payloads working: a missing key deserializes to `null`.
  <!-- release-note: impact=internal linear=TDD-5618 -->

## 3.13.0

### Minor Changes

- 8b14f31: Add an optional description to the first and second pro reminders

  - Accept a nullable `description` as the last constructor parameter of `ToolsProResponseReminderNotificationData` and `ToolsProSecondReminderNotificationData`, kept unchanged in the serialized payload.
  - Hand the description to the email template variables as received, so the template can display it.
  - Keep existing senders and older payloads working: a missing `description` key deserializes to `null`.
  <!-- release-note: impact=internal linear=TDD-5607 -->

## 3.12.0

### Minor Changes

- 9b014a8: Add event correlation fields to the status and engagement payloads

  - `StatusPayload` gains nullable `event_id`, `send_event_id`, `occurred_at`, `kind` and `failure_reason`.
  - `EngagementPayload` gains nullable `event_id`, `send_event_id` and `occurred_at`.
  - A message produced by an older service version still deserializes: missing keys and an unknown `kind` become `null`.

## 3.11.1

### Patch Changes

- f7bdc11: Stop choosing the whitelabel template in the data classes

  `MarketplaceUnclaimedDemandReminderNotificationData` and `MarketplaceAssignationActivationNotificationData` no longer override `emailTemplate()`: it returns the type slug whatever `is_pro_website` says. The service picks the whitelabel variant once the type is pinned to v3. `is_pro_website` stays in the payload.

## 3.11.0

### Minor Changes

- fbce72e: Add the V3 email fields and four notification types

  - Add nullable constructor fields to 13 email `*NotificationData` classes (demand card, interested and declined links, pro list, rating links, location, pro contact). A payload without the new keys still deserializes.
  - Keep existing parameters unchanged (name, type, order).
  - Add `is_direct` and `is_pro_website` next to `demand_type` and `demand_source`, because Mustachio cannot compare strings.
  - Target the whitelabel Postmark alias from `emailTemplate()` when `is_pro_website` is true, for the unclaimed demand reminder and the assignation activation.
  - Expose `has_pro_logo` in the email variables of the unclaimed demand reminder and the assignation activation (true when `pro_logo` is not empty), as the whitelabel layout reads it.
  - Add `marketplace.new-interested-pros`, `marketplace.assigned-pros-reminder`, `marketplace.platform-feedback` and `marketplace.platform-feedback-reminder`, all email only.

## 3.10.0

### Minor Changes

- c24d0f2: Deliver the first pro response reminder by email only

  - Deliver the first pro response reminder by email only, never on registered devices.
  - Offer email as the single channel for the first pro response reminder in the preference grid.
  - Reject a device choice for the first pro response reminder on preference update (422).
  - Ignore a device refusal stored earlier for the first pro response reminder, without error.

## 3.9.2

### Patch Changes

- 45ffba8: Reconcile the Netherlands/English combination to en-NL

  `nl-en` was absent from `LocaleNormalizer::PROPRIETARY_MAP`, so it fell
  through to the positional intl fallback, which read `nl` as the language and
  `EN` as the region. `EN` is not a registered ISO 3166-1 region, so the
  resulting `nl-EN` was not a valid BCP 47 tag: the notification was composed
  in Dutch and sent from the Belgian sender identity instead of the Dutch one.

  The map now carries `nl-en => en-NL`. `fr-fr`, `nl-nl` and `en-nl` were
  removed at the same time: the fallback already reconciles them to the same
  values, which the reconciliation matrix test pins. Every remaining entry is
  one the fallback would otherwise get wrong.

## 3.9.1

### Patch Changes

- bde4224: Wire pro_name into the email sender name for whitelabel notifications

  `WhitelabelDemandReceivedNotificationData` and
  `WhitelabelNewChatMessageNotificationData` are `final` and relied on the
  default `RendersEmail` trait, which built `EmailContent` without the
  `senderName` added in `3.9.0`. Since both classes are `final` and their
  `emailVariables()` override point is `protected`, mkp-backend had no way to
  supply it from outside the package.

  Both classes now override `toEmail()` to pass their existing `pro_name`
  property as `EmailContent::$senderName`. No new field and no constructor
  change: `pro_name` was already there for the email template variables.

## 3.9.0

### Minor Changes

- 4f45716: Add an optional sender display name to EmailContent

  `EmailContent` gains an optional `senderName` field (`?string`, default `null`)
  so a caller can request that an outgoing email display a name (e.g. a
  professional's name) in the `From` header while the technical sender address
  stays unchanged:

  ```
  De : A3D CONSTRUCT <noreply@trustup.be>
  ```

  Backward compatible: every existing `EmailCapable` implementation leaves this
  field unset, which is identical to today's behavior. The service sanitizes
  the value before using it (strips `<`, `>`, `"`, commas and line breaks to
  prevent From-header injection, truncates to 78 characters) and falls back to
  the plain configured address when nothing meaningful is left after
  sanitization.

## 3.8.0

### Minor Changes

- e5c4656: Add dedicated whitelabel notification types for the website demand flow, and remove pro identity fields from marketplace DTOs

  - New `NotificationType::WhitelabelDemandReceivedNotification` and `WhitelabelNewChatMessageNotification`, backed by `WhitelabelDemandReceivedNotificationData` and `WhitelabelNewChatMessageNotificationData`
  - These carry `pro_name`, `pro_phone`, `pro_email` and `pro_logo` (with `has_pro_logo` derived in `emailVariables()`), so a website demand can render the professional's identity instead of TrustUp's
  - `MarketplaceDemandReceivedNotificationData` and `MarketplaceNewChatMessageForCustomerNotificationData` no longer carry these pro fields: the marketplace flow keeps the TrustUp identity and has no use for them
  - A template can only be bound to one Postmark layout, so the marketplace and website flows now use separate `NotificationType` cases instead of sharing one data class for both identities

## 3.7.0

### Minor Changes

- 91ed9c1: Deliver push notifications to professionals for new demands, chat messages, and response reminders

  - Sends the new-demand, new-chat-message, and response-reminder notifications by push to professionals with a registered device, in addition to email
  - Tags every push payload with `notification_type` so the mobile app can route a tap to the right screen, ending the send in error if the type cannot be determined
  - Coerces non-text accompanying values to text before handing them to the push provider, and ends the send in error on an unconvertible value or a rejected payload key instead of failing silently or exhausting retries
  - Keeps the freemium new-demand notification email-only, since its recipients have no registered devices

## 3.6.0

### Minor Changes

- b682c06: Add pro fields to marketplace demand-received and new-chat-message notification DTOs

  - `MarketplaceDemandReceivedNotificationData` and `MarketplaceNewChatMessageForCustomerNotificationData` now accept nullable `pro_name`, `pro_phone`, `pro_email` and `pro_logo`
  - `has_pro_logo` is derived automatically from `pro_logo` and exposed in the email template variables

## 3.5.0

### Minor Changes

- b23de44: Add the ToolsProSecondReminderNotification type for the second pro reminder

  - Adds `ToolsProSecondReminderNotificationData`, mirroring `ToolsProResponseReminderNotificationData` with an extra nullable `city` field, transmitted raw (no PHP normalization)
  - Registers `NotificationType::ToolsProSecondReminderNotification` (`tools.pro-second-reminder.notification`), mapped to its data class and to `Source::Tools`

## 3.4.0

### Minor Changes

- cc6ad4c: Add cometchat_group_guid and locale to MarketplaceNewChatMessageForCustomerNotificationData

  - New `locale` (required) and `cometchat_group_guid` (nullable) constructor properties, so consumers can build a deep-link to the CometChat conversation (`/{locale}/espace-membre/messages?conversation={cometchat_group_guid}`).
  - `locale` has no default, so any caller still using positional arguments for this DTO must be updated to pass it.

## 3.3.1

### Patch Changes

- 0a8f555: Default Kafka compression to none instead of lz4

  - Azure Event Hubs (Standard tier) silently rejects lz4-compressed produce requests, so any notification large enough to be compressed never reached the topic. The default is now `none`, which produces reliably across Event Hubs and Redpanda.

## 3.3.0

### Minor Changes

- 2a16b5b: Own the Kafka transport options in the KafkaFactory

  - The factory now sets the producer compression codec (default lz4), the producer message size cap (default 1MB, the Event Hubs limit) and the consumer offset reset (default latest) explicitly on the builder, read from the package's own config.
  - These previously fell through to `mateusjunges/laravel-kafka`'s `config/kafka.php` defaults per host app, so two apps could diverge (e.g. one compressing snappy, another none). The factory is now the single source of truth for the notifications transport, independent of any host `config/kafka.php`.
  - New env keys: `TRUSTUP_IO_NOTIFICATIONS_KAFKA_COMPRESSION`, `TRUSTUP_IO_NOTIFICATIONS_KAFKA_OFFSET_RESET`, `TRUSTUP_IO_NOTIFICATIONS_KAFKA_MESSAGE_MAX_BYTES`.

## 3.2.0

### Minor Changes

- f4562d2: Own the Kafka connection layer in the contracts package

  - Add a `KafkaFactory` that builds producers and consumers with SASL applied from the package's own config, so any host app (client or service) authenticates against SASL brokers (Azure Event Hubs) without wiring the transport itself.
  - Publish a `trustup-io-notifications-contracts` config holding the Kafka connection (brokers, security protocol, SASL, consumer group id), the four topics, and the source, read from `TRUSTUP_IO_NOTIFICATIONS_*` env keys.
  - Fail loud with `MissingKafkaCredentialsException` when the security protocol expects SASL but credentials are missing, instead of silently connecting unauthenticated.

## 3.1.0

### Minor Changes

- c7e1031: Add ToolsNewDemandForProfessionalFreemiumNotification enum case and data class

  - Add `NotificationType::ToolsNewDemandForProfessionalFreemiumNotification` enum case
  - Add `ToolsNewDemandForProfessionalFreemiumNotificationData` class carrying the notification payload

## 3.0.0

### Major Changes

- d74da23: Remove legacy_conversation_id from MarketplaceNewChatMessageForCustomerNotificationData

  - Breaking: `legacy_conversation_id` is removed from the constructor of `MarketplaceNewChatMessageForCustomerNotificationData`; the new constructor signature is `base_url`, `demand_id`, `claim_token` (nullable). The field only made sense for migrated legacy conversations and is no longer structural data for the notification.
  - `fromArray()` silently ignores a lingering `legacy_conversation_id` key in payloads produced by producers not yet updated, so no data migration is required.

## 2.0.0

### Major Changes

- 1f193ba: Adjust marketplace notification data fields following the base_url change

  - `MarketplaceDemandReceivedNotificationData` gains a nullable `first_name` field.
  - `MarketplaceUserAssignmentNotificationData` gains a nullable `claim_token` field.
  - `MarketplaceAssignationActivationNotificationData` gains a nullable `claim_token` field, replacing the removed `action_url` field.
  - Breaking: `action_url` is removed from `MarketplaceUserReassignNotificationData`; callers must rely on the existing nullable `claim_token` instead.

## 1.0.0

### Major Changes

- 493c1b4: Require a base_url field on every notification data class

  - Every `NotificationData` implementation in `src/Data/` now takes a required `base_url` constructor argument, letting email templates build absolute links.
  - Breaking: existing callers constructing these classes directly, or calling their `fromArray()`, must now provide `base_url`.

## 0.14.0

### Minor Changes

- 0d91807: Add unclaimed demand reminder notification type

  - Add `MarketplaceUnclaimedDemandReminderNotificationData` (EmailCapable)
  - Add `NotificationType::MarketplaceUnclaimedDemandReminderNotification` enum case
  - Wire the new case into `dataClass()` and `source()` resolution

## 0.13.0

### Minor Changes

- 9b248a6: Add marketplace user-assignment notification type

  - Add `MarketplaceUserAssignmentNotificationData` carrying `demand_id` and `professional_count`, email-capable
  - Add `NotificationType::MarketplaceUserAssignmentNotification` enum case (`marketplace.user-assignment.notification`)
  - Map the new type to `Source::Marketplace` and its dedicated data class
  - Restrict supported channels for this type to email only

## 0.12.0

### Minor Changes

- c875cbf: Add ToolsNewDemandForProfessionalNotification type

  - Introduce `ToolsNewDemandForProfessionalNotificationData`, an email-capable
    notification DTO carrying the demand, professional, workfield, city, title,
    and description.
  - Add the `ToolsNewDemandForProfessionalNotification` enum case, wired into
    `dataClass()` and `source()` (Source::Tools).
  - Notifies a professional that an incoming demand matches their profile.

## 0.11.0

### Minor Changes

- 75f994e: Add marketplace satisfaction survey notification contract

  - Add `MarketplaceSatisfactionSurveyNotificationData`, a new `EmailCapable` notification data class carrying `demand_id` and `satisfaction_token`.
  - Add the `MarketplaceSatisfactionSurveyNotification` case to `NotificationType`.
  - Wire the new case into `dataClass()` and `source()` (resolves to `Source::Marketplace`).

## 0.10.0

### Minor Changes

- 4a542d7: Add ToolsNewChatMessageForProfessional notification type

  - Add `ToolsNewChatMessageForProfessionalNotificationData` (EmailCapable) with `demand_id` and `demand_professional_id` integer fields
  - Add `NotificationType::ToolsNewChatMessageForProfessionalNotification` enum case
  - Wire the new case into `dataClass()`, mapping it to its data class
  - Wire the new case into `source()`, mapping it to the Tools source

## 0.9.0

### Minor Changes

- f6d5549: Add the marketplace assignation-activation notification type

  - Add the `marketplace.assignation-activation.notification` type with `MarketplaceAssignationActivationNotificationData` (`demand_id`, `action_url`), bound to the marketplace source, email only.

## 0.8.0

### Minor Changes

- 82b862b: Add marketplace new chat message notification data for customers

  - Add `MarketplaceNewChatMessageForCustomerNotificationData` (EmailCapable) with `demand_id`, `legacy_conversation_id`, and optional `claim_token` fields
  - Add `NotificationType::MarketplaceNewChatMessageForCustomerNotification` enum case
  - Wire the new type into `dataClass()`, `source()` (Marketplace), and `supportedChannels()` (email only)

## 0.7.0

### Minor Changes

- 90e41e4: Point the demand-transmitted email at the client's own demand

  - Replace `pro_slug` with `demand_id` (int) and `claim_token` in `MarketplaceDemandTransmittedNotificationData`; the payload is now `first_name`, `pro_name`, `demand_id`, `claim_token`
  - The email's call to action linked to the contractor page with a review modal, copy-pasted from the review-request template, which contradicted its own copy ("suivre l'avancement depuis votre espace membre"). It now opens the demand in the member area, authorised by the claim token
  - The four Postmark templates were updated to match, which also fixes the language segment: every language hardcoded `/en/` in the link

## 0.6.0

### Minor Changes

- 20f2ed5: Add the demand-transmitted email notification type for the marketplace source

  - Add `NotificationType::MarketplaceDemandTransmittedNotification` (`marketplace.demand-transmitted.notification`), bound to the marketplace source and email as its only supported channel
  - Add `MarketplaceDemandTransmittedNotificationData` (`first_name`, `pro_name`, `pro_slug`) as the payload for this notification
  - Drop `demand_professional_id` from `MarketplaceReviewRequestNotificationData`; the review-request payload is `first_name`, `pro_name`, `pro_slug` only

- 20f2ed5: Add the review-request email notification type for the marketplace source

  - Add `NotificationType::MarketplaceReviewRequestNotification` (`marketplace.review-request.notification`), bound to the marketplace source and email as its only supported channel
  - Add `MarketplaceReviewRequestNotificationData` (`first_name`, `pro_name`, `pro_slug`) as the payload for this notification
  - Wire the new type into the existing registry-driven send, preference grid, and validation paths with no additional code

- 20f2ed5: Refocus the notification type registry on real notifications

  - Add the `tools.new-demand.notification` type with `ToolsNewDemandNotificationData` (`first_name`, `workfield_name`, `demand_professional_id`), bound to the tools source, email only. `demand_professional_id` is carried through to the status and engagement feedback so a consuming app can correlate a delivered/opened/clicked event back to its own demand professional.
  - Remove the unused `tools.comment.notification` type and `ToolsCommentNotificationData`, which had no real notification behind it.

## 0.5.1

### Patch Changes

- 59709ec: Align internal dependency constraint with monorepo-builder in CI

## 0.5.0

### Minor Changes

- fd5ac83: Publish packages with the aligned dependency constraint

## 0.4.0

### Minor Changes

- eaedf36: Publish packages to their Packagist mirrors

## 0.3.0

### Minor Changes

- b9787a5: Publish the shared contracts package to Packagist

## 0.2.0

### Minor Changes

- f27d163: First public release of the shared contracts package

  - Wire types, notification data classes, capability interfaces, and enums exchanged between source applications and the notifications service.
  - Envelope serialization with versioned routing and strict validation.
  - Installable via `composer require deegitalbe/laravel-trustup-io-notifications-contracts`.
