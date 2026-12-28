<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3UseragentstatisticsQueryParams extends DTO
{
    public int $CampaignID;

    public int $ContactsList;

    public string $CustomCampaign;

    public string $Event;

    public string $ExcludePlatform;

    public string $From;

    public string $FromDomain;

    public int $FromID;

    public string $FromTS;

    public int $FromType;

    public bool $IsDeleted;

    public bool $IsNewsletterTool;

    public bool $IsStarred;

    public int $Limit;

    public int $Offset;

    public string $Period;

    public string $Platform;

    public string $Sort;

    public string $ToTS;

    public bool $countOnly;
}
