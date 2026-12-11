<?php

declare(strict_types=1);

namespace MailjetSDK\Enums;

/**
 * Enable or disable click tracking on this message. This property will overwrite the preferences selected in the [Mailjet account](https://app.mailjet.com/account/settings). Equivalent of using `X-Mailjet-TrackClick` header through SMTP.
 *
 * Allowed Values:
 *   - `account_default` = use the values specified in the [Mailjet account](https://app.mailjet.com/account/settings)
 *   - `disabled` = disable tracking for this message
 *   - `enabled` = enable tracking for this message
 *   - `anon` = record clicks without linking them to the individual recipient
 *
 * This property is set per message object, so a single request can carry different values for different recipients - for example `enabled` for contacts who consented to tracking and `disabled` or `anon` for those who did not. Use `CustomCampaign` to keep those messages grouped under one campaign for reporting.
 *
 * Default value: `account_default`
 *
 * Used by:
 * - NewSendAPIv31Send.MessagesItem.TrackClicks
 * - NewSendAPIv31Send.MessagesItem.TrackOpens
 */
enum TrackClicksEnum: string
{
    case AccountDefault = 'account_default';
    case Anon = 'anon';
    case Disabled = 'disabled';
    case Enabled = 'enabled';
}
