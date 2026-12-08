<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Eventcallbackurl;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'Backup' => 'Backup',
            'EventType' => 'EventType',
            'Status' => 'Status',
            'Version' => 'Version',
        ],
    ];

    public ?bool $Backup;
    public ?int $EventType;
    public ?string $Status;
    public ?int $Version;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $Backup = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $EventType = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Status = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $Version = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($Backup !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Backup = $Backup;
        }
        if ($EventType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->EventType = $EventType;
        }
        if ($Status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Status = $Status;
        }
        if ($Version !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Version = $Version;
        }
        $this->validateLevel('request');
    }
}
