<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetV3BouncestatisticsQuery extends QueryParams
{
    public int $CampaignID;

    public int $ContactsList;

    public string $EventFromTs;

    public string $EventToTs;

    public string $FromTS;

    public string $Period;

    public string $ToTS;
}
