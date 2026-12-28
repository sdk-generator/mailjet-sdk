<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Clickstatistics;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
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

    public int $MessageID;

    public int $MessageStatus;

    public string $Period;

    public string $ToTS;
}
