<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Bouncestatistics;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $CampaignID;

    public int $ContactsList;

    public string $EventFromTs;

    public string $EventToTs;

    public string $FromTS;

    public string $Period;

    public string $ToTS;
}
