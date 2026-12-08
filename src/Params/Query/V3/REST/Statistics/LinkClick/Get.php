<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Statistics\LinkClick;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'CampaignID',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'CampaignID' => 'CampaignID',
        ],
    ];

    public int $CampaignID;

    public function __construct(int $CampaignID)
    {
        $this->CampaignID = $CampaignID;
        $this->validateLevel('request');
    }
}
