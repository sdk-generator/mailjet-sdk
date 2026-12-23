<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3ToplinkclickedQueryParams extends DTO
{
    public bool $ActualClicks;

    public int $CampaignID;

    public int $Contact;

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

    public int $Message;

    public int $Offset;

    public string $Period;

    public string $Sort;

    public string $ToTS;

    public bool $countOnly;
}
