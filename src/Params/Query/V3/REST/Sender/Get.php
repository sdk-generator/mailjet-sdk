<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Sender;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'DnsID' => 'DnsID',
            'Domain' => 'Domain',
            'Email' => 'Email',
            'IsDomainSender' => 'IsDomainSender',
            'LocalPart' => 'LocalPart',
            'ShowDeleted' => 'ShowDeleted',
            'Status' => 'Status',
        ],
    ];

    public ?int $DnsID;
    public ?string $Domain;
    public ?string $Email;
    public ?bool $IsDomainSender;
    public ?string $LocalPart;
    public ?bool $ShowDeleted;
    public ?string $Status;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $DnsID = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Domain = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Email = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsDomainSender = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $LocalPart = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $ShowDeleted = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Status = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($DnsID !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->DnsID = $DnsID;
        }
        if ($Domain !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Domain = $Domain;
        }
        if ($Email !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Email = $Email;
        }
        if ($IsDomainSender !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IsDomainSender = $IsDomainSender;
        }
        if ($LocalPart !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->LocalPart = $LocalPart;
        }
        if ($ShowDeleted !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ShowDeleted = $ShowDeleted;
        }
        if ($Status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Status = $Status;
        }
        $this->validateLevel('request');
    }
}
