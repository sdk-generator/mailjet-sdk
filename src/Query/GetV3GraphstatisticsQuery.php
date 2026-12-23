<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class GetV3GraphstatisticsQuery extends QueryParams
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

    public int $MessageStatus;

    public string $Period;

    #[Required]
    public string $Scale;

    public int $TimeShift;

    public string $ToTS;

    public int $WorkflowID;
}
