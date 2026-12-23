<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetV3OpeninformationQuery extends QueryParams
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

    public int $MessageStatus;

    public string $Period;

    public string $ToTS;
}
