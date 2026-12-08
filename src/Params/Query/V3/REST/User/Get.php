<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\User;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'IsActivated' => 'IsActivated',
            'NewEmail' => 'NewEmail',
            'UserName' => 'UserName',
        ],
    ];

    public ?bool $IsActivated;
    public ?string $NewEmail;
    public ?string $UserName;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $IsActivated = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $NewEmail = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $UserName = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($IsActivated !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IsActivated = $IsActivated;
        }
        if ($NewEmail !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->NewEmail = $NewEmail;
        }
        if ($UserName !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->UserName = $UserName;
        }
        $this->validateLevel('request');
    }
}
