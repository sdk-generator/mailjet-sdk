<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Statistics\RecipientEsp;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'CampaignID',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'CampaignID' => 'CampaignID',
            'ESP_Name' => 'ESP_Name',
        ],
    ];

    public int $CampaignID;
    public ?int $ESP_Name;

    public function __construct(int $CampaignID, int|null|\SDKGenerator\Runtime\Omitted $ESP_Name = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->CampaignID = $CampaignID;
        if ($ESP_Name !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ESP_Name = $ESP_Name;
        }
        $this->validateLevel('request');
    }
}
