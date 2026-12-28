<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Messagestatistics;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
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

    public int $MessageStatus;

    public string $Period;

    public bool $ProcessTotalClicksCount;

    public bool $ProcessTotalOpensCount;

    public string $ToTS;
}
