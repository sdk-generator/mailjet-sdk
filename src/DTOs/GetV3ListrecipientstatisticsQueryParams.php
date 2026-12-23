<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3ListrecipientstatisticsQueryParams extends DTO
{
    public bool $Blocked;

    public bool $Bounced;

    public bool $Click;

    public int $Contact;

    public int $ContactsList;

    public bool $IsExcludedFromCampaigns;

    public bool $IsUnsubscribed;

    public string $LastActivityAt;

    public int $Limit;

    public string $MaxLastActivityAt;

    public string $MaxUnsubscribedAt;

    public string $MinLastActivityAt;

    public string $MinUnsubscribedAt;

    public int $Offset;

    public bool $Open;

    public bool $Queued;

    public bool $Sent;

    public bool $ShowExtraData;

    public string $Sort;

    public bool $Spam;

    public string $TimeZone;

    public bool $Unsubscribed;

    public bool $countOnly;
}
