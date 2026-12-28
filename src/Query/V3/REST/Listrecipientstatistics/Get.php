<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Listrecipientstatistics;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $Blocked;

    public bool $Bounced;

    public bool $Click;

    public int $Contact;

    public int $ContactsList;

    public bool $IsExcludedFromCampaigns;

    public bool $IsUnsubscribed;

    public string $LastActivityAt;

    public string $MaxLastActivityAt;

    public string $MaxUnsubscribedAt;

    public string $MinLastActivityAt;

    public string $MinUnsubscribedAt;

    public bool $Open;

    public bool $Queued;

    public bool $Sent;

    public bool $ShowExtraData;

    public bool $Spam;

    public string $TimeZone;

    public bool $Unsubscribed;
}
