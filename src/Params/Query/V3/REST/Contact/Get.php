<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Contact;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'Campaign' => 'Campaign',
            'ContactsList' => 'ContactsList',
            'IsExcludedFromCampaigns' => 'IsExcludedFromCampaigns',
            'LastActivityAt' => 'LastActivityAt',
        ],
    ];

    public ?int $Campaign;
    public ?int $ContactsList;
    public ?bool $IsExcludedFromCampaigns;
    public ?string $LastActivityAt;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $Campaign = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $ContactsList = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsExcludedFromCampaigns = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $LastActivityAt = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($Campaign !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Campaign = $Campaign;
        }
        if ($ContactsList !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ContactsList = $ContactsList;
        }
        if ($IsExcludedFromCampaigns !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IsExcludedFromCampaigns = $IsExcludedFromCampaigns;
        }
        if ($LastActivityAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->LastActivityAt = $LastActivityAt;
        }
        $this->validateLevel('request');
    }
}
