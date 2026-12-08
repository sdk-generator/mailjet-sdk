<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Metasender;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'DNS' => 'DNS',
        ],
    ];

    public ?int $DNS;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $DNS = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($DNS !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->DNS = $DNS;
        }
        $this->validateLevel('request');
    }
}
