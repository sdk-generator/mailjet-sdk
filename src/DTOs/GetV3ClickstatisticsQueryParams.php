<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3ClickstatisticsQueryParams extends DTO
{
    public int $CampaignID;

    public int $ContactsList;

    public string $CustomCampaign;

    public string $EventFromTs;

    public string $EventToTs;

    public string $From;

    public string $FromDomain;

    public int $FromID;

    public string $FromTS;

    public int $FromType;

    public bool $IsDeleted;

    public bool $IsNewsletterTool;

    public int $Limit;

    public int $MessageID;

    public int $MessageStatus;

    public int $Offset;

    public string $Period;

    public string $Sort;

    public string $ToTS;

    public bool $countOnly;
}
