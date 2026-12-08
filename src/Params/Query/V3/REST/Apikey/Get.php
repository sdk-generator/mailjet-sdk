<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Apikey;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'APIKey' => 'APIKey',
            'IsActive' => 'IsActive',
            'IsMaster' => 'IsMaster',
            'Name' => 'Name',
        ],
    ];

    public ?string $APIKey;
    public ?bool $IsActive;
    public ?bool $IsMaster;
    public ?string $Name;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $APIKey = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsActive = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsMaster = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Name = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($APIKey !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->APIKey = $APIKey;
        }
        if ($IsActive !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IsActive = $IsActive;
        }
        if ($IsMaster !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IsMaster = $IsMaster;
        }
        if ($Name !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Name = $Name;
        }
        $this->validateLevel('request');
    }
}
