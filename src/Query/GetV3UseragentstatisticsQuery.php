<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetV3UseragentstatisticsQuery extends QueryParams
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

    public string $Period;

    public string $Platform;

    public string $ToTS;
}
