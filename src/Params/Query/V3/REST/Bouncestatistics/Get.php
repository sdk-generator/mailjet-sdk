<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Bouncestatistics;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'CampaignID' => 'CampaignID',
            'ContactsList' => 'ContactsList',
            'EventFromTs' => 'EventFromTs',
            'EventToTs' => 'EventToTs',
            'FromTS' => 'FromTS',
            'Period' => 'Period',
            'ToTS' => 'ToTS',
        ],
    ];

    public ?int $CampaignID;
    public ?int $ContactsList;
    public ?string $EventFromTs;
    public ?string $EventToTs;
    public ?string $FromTS;
    public ?string $Period;
    public ?string $ToTS;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $CampaignID = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $ContactsList = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $EventFromTs = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $EventToTs = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $FromTS = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Period = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ToTS = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($CampaignID !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->CampaignID = $CampaignID;
        }
        if ($ContactsList !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ContactsList = $ContactsList;
        }
        if ($EventFromTs !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->EventFromTs = $EventFromTs;
        }
        if ($EventToTs !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->EventToTs = $EventToTs;
        }
        if ($FromTS !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->FromTS = $FromTS;
        }
        if ($Period !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Period = $Period;
        }
        if ($ToTS !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ToTS = $ToTS;
        }
        $this->validateLevel('request');
    }
}
