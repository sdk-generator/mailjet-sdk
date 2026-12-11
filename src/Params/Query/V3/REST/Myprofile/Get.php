<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Myprofile;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?int $User;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $User = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($User !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->User = $User;
        }
        $this->validateLevel('request');
    }
}
