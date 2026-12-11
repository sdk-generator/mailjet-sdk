<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Contactmetadata;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?string $DataType;
    public ?string $Namespace;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $DataType = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Namespace = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($DataType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->DataType = $DataType;
        }
        if ($Namespace !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Namespace = $Namespace;
        }
        $this->validateLevel('request');
    }
}
