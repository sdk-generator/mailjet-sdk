<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Statcounters;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'CounterResolution',
        'CounterSource',
        'CounterTiming',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'CounterResolution' => 'CounterResolution',
            'CounterSource' => 'CounterSource',
            'CounterTiming' => 'CounterTiming',
            'FromTS' => 'FromTS',
            'SourceID' => 'SourceID',
            'ToTS' => 'ToTS',
        ],
    ];

    public string $CounterResolution;
    public string $CounterSource;
    public string $CounterTiming;
    public ?string $FromTS;
    public ?int $SourceID;
    public ?string $ToTS;

    public function __construct(string $CounterResolution, string $CounterSource, string $CounterTiming, string|null|\SDKGenerator\Runtime\Omitted $FromTS = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $SourceID = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ToTS = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->CounterResolution = $CounterResolution;
        $this->CounterSource = $CounterSource;
        $this->CounterTiming = $CounterTiming;
        if ($FromTS !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->FromTS = $FromTS;
        }
        if ($SourceID !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->SourceID = $SourceID;
        }
        if ($ToTS !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ToTS = $ToTS;
        }
        $this->validateLevel('request');
    }
}
