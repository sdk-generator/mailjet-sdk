<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Senderstatistics;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'Domain' => 'Domain',
            'Email' => 'Email',
            'Sender' => 'Sender',
        ],
    ];

    public ?string $Domain;
    public ?string $Email;
    public ?int $Sender;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $Domain = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Email = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $Sender = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($Domain !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Domain = $Domain;
        }
        if ($Email !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Email = $Email;
        }
        if ($Sender !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Sender = $Sender;
        }
        $this->validateLevel('request');
    }
}
