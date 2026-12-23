<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3GraphstatisticsQueryParams extends DTO
{
    public int $CampaignID;

    public int $ContactID;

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

    public string $Scale;

    public string $Sort;

    public int $TimeShift;

    public string $ToTS;

    public int $WorkflowID;

    public bool $countOnly;
}
