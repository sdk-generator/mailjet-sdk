<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3MessagestatisticsQueryParams extends DTO
{
    public int $CampaignID;

    public string $ContactEmail;

    public int $ContactID;

    public int $ContactListID;

    public int $ContactsList;

    public string $CustomCampaign;

    public string $From;

    public string $FromDomain;

    public int $FromID;

    public string $FromTS;

    public int $FromType;

    public bool $IsDeleted;

    public bool $IsNewsletterTool;

    public bool $IsStarred;

    public int $Limit;

    public int $MessageStatus;

    public int $Offset;

    public string $Period;

    public bool $ProcessTotalClicksCount;

    public bool $ProcessTotalOpensCount;

    public string $Sort;

    public string $ToTS;

    public bool $countOnly;
}
