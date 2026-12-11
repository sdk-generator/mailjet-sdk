<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Statistics\LinkClick;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'CampaignID',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public int $CampaignID;

    public function __construct(int $CampaignID)
    {
        $this->CampaignID = $CampaignID;
        $this->validateLevel('request');
    }
}
