<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Contactdata;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'Campaign' => 'Campaign',
            'ContactEmail' => 'ContactEmail',
            'ContactsList' => 'ContactsList',
            'Fields' => 'Fields',
            'LastActivityAt' => 'LastActivityAt',
        ],
    ];

    public ?int $Campaign;
    public ?string $ContactEmail;
    public ?int $ContactsList;
    public ?string $Fields;
    public ?string $LastActivityAt;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $Campaign = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ContactEmail = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $ContactsList = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Fields = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $LastActivityAt = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($Campaign !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Campaign = $Campaign;
        }
        if ($ContactEmail !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ContactEmail = $ContactEmail;
        }
        if ($ContactsList !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ContactsList = $ContactsList;
        }
        if ($Fields !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Fields = $Fields;
        }
        if ($LastActivityAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->LastActivityAt = $LastActivityAt;
        }
        $this->validateLevel('request');
    }
}
