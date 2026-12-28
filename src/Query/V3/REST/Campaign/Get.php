<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Campaign;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $CampaignID;

    public int $ContactsListID;

    public string $CustomCampaign;

    public string $From;

    public string $FromDomain;

    public int $FromID;

    public string $FromTS;

    public int $FromType;

    public bool $IsDeleted;

    public bool $IsNewsletterTool;

    public bool $IsStarred;

    public string $Period;

    public string $ToTS;

    public int $WorkflowID;
}
