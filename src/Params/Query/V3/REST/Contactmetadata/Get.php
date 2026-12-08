<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Contactmetadata;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'DataType' => 'DataType',
            'Namespace' => 'Namespace_',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'Namespace' => 'Namespace_',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'Namespace_' => 'Namespace',
    ];

    public ?string $DataType;
    public ?string $Namespace_;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $DataType = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Namespace_ = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($DataType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->DataType = $DataType;
        }
        if ($Namespace_ !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Namespace_ = $Namespace_;
        }
        $this->validateLevel('request');
    }
}
