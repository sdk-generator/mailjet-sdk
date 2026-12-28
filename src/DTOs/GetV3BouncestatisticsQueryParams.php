<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3BouncestatisticsQueryParams extends DTO
{
    public int $CampaignID;

    public int $ContactsList;

    public string $EventFromTs;

    public string $EventToTs;

    public string $FromTS;

    public int $Limit;

    public int $Offset;

    public string $Period;

    public string $Sort;

    public string $ToTS;

    public bool $countOnly;
}
