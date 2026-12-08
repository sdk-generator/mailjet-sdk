<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Dns;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'IsCheckInProgress' => 'IsCheckInProgress',
            'IsSenderIdentified' => 'IsSenderIdentified',
            'IsYahooFBL' => 'IsYahooFBL',
            'MaxLastCheckAt' => 'MaxLastCheckAt',
            'MinLastCheckAt' => 'MinLastCheckAt',
            'SPFStatus' => 'SPFStatus',
        ],
    ];

    public ?bool $IsCheckInProgress;
    public ?bool $IsSenderIdentified;
    public ?bool $IsYahooFBL;
    public ?string $MaxLastCheckAt;
    public ?string $MinLastCheckAt;
    public ?string $SPFStatus;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $IsCheckInProgress = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsSenderIdentified = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsYahooFBL = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $MaxLastCheckAt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $MinLastCheckAt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $SPFStatus = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($IsCheckInProgress !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IsCheckInProgress = $IsCheckInProgress;
        }
        if ($IsSenderIdentified !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IsSenderIdentified = $IsSenderIdentified;
        }
        if ($IsYahooFBL !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IsYahooFBL = $IsYahooFBL;
        }
        if ($MaxLastCheckAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->MaxLastCheckAt = $MaxLastCheckAt;
        }
        if ($MinLastCheckAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->MinLastCheckAt = $MinLastCheckAt;
        }
        if ($SPFStatus !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->SPFStatus = $SPFStatus;
        }
        $this->validateLevel('request');
    }
}
