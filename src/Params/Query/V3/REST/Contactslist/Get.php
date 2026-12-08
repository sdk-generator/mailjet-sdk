<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Contactslist;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'Address' => 'Address',
            'ExcludeID' => 'ExcludeID',
            'IsDeleted' => 'IsDeleted',
            'Name' => 'Name',
        ],
    ];

    public ?string $Address;
    public ?int $ExcludeID;
    public ?bool $IsDeleted;
    public ?string $Name;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $Address = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $ExcludeID = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsDeleted = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Name = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($Address !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Address = $Address;
        }
        if ($ExcludeID !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ExcludeID = $ExcludeID;
        }
        if ($IsDeleted !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IsDeleted = $IsDeleted;
        }
        if ($Name !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Name = $Name;
        }
        $this->validateLevel('request');
    }
}
