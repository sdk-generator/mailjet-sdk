<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Contactfilter;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?bool $ShowDeleted;
    public ?string $Status;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $ShowDeleted = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Status = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($ShowDeleted !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ShowDeleted = $ShowDeleted;
        }
        if ($Status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Status = $Status;
        }
        $this->validateLevel('request');
    }
}
