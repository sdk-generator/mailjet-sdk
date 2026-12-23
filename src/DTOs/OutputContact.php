<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputContact extends DTO
{
    public bool $IsExcludedFromCampaigns;

    public string $Name;

    public string $CreatedAt;

    public int $DeliveredCount;

    public string $Email;

    public string $ExclusionFromCampaignsUpdatedAt;

    public int $ID;

    public bool $IsOptInPending;

    public bool $IsSpamComplaining;

    public string $LastActivityAt;

    public string $LastUpdateAt;

    public string $UnsubscribedAt;

    public string $UnsubscribedBy;
}
