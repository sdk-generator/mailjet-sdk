<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Liststatistics;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'Address' => 'Address',
            'CalcExcludedSubscriber' => 'CalcExcludedSubscriber',
            'ContactsListID' => 'ContactsListID',
            'ExcludeID' => 'ExcludeID',
        ],
    ];

    public ?string $Address;
    public ?bool $CalcExcludedSubscriber;
    public ?int $ContactsListID;
    public ?int $ExcludeID;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $Address = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $CalcExcludedSubscriber = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $ContactsListID = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $ExcludeID = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($Address !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Address = $Address;
        }
        if ($CalcExcludedSubscriber !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->CalcExcludedSubscriber = $CalcExcludedSubscriber;
        }
        if ($ContactsListID !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ContactsListID = $ContactsListID;
        }
        if ($ExcludeID !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ExcludeID = $ExcludeID;
        }
        $this->validateLevel('request');
    }
}
