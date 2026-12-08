<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Listrecipient;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'Active' => 'Active',
            'Blocked' => 'Blocked',
            'Contact' => 'Contact',
            'ContactEmail' => 'ContactEmail',
            'ContactsList' => 'ContactsList',
            'IgnoreDeleted' => 'IgnoreDeleted',
            'IsExcludedFromCampaigns' => 'IsExcludedFromCampaigns',
            'LastActivityAt' => 'LastActivityAt',
            'ListName' => 'ListName',
            'Opened' => 'Opened',
            'Unsub' => 'Unsub',
        ],
    ];

    public ?bool $Active;
    public ?bool $Blocked;
    public ?int $Contact;
    public ?string $ContactEmail;
    public ?int $ContactsList;
    public ?bool $IgnoreDeleted;
    public ?bool $IsExcludedFromCampaigns;
    public ?string $LastActivityAt;
    public ?string $ListName;
    public ?bool $Opened;
    public ?bool $Unsub;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $Active = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Blocked = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $Contact = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ContactEmail = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $ContactsList = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IgnoreDeleted = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsExcludedFromCampaigns = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $LastActivityAt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ListName = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Opened = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Unsub = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($Active !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Active = $Active;
        }
        if ($Blocked !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Blocked = $Blocked;
        }
        if ($Contact !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Contact = $Contact;
        }
        if ($ContactEmail !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ContactEmail = $ContactEmail;
        }
        if ($ContactsList !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ContactsList = $ContactsList;
        }
        if ($IgnoreDeleted !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IgnoreDeleted = $IgnoreDeleted;
        }
        if ($IsExcludedFromCampaigns !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IsExcludedFromCampaigns = $IsExcludedFromCampaigns;
        }
        if ($LastActivityAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->LastActivityAt = $LastActivityAt;
        }
        if ($ListName !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ListName = $ListName;
        }
        if ($Opened !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Opened = $Opened;
        }
        if ($Unsub !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Unsub = $Unsub;
        }
        $this->validateLevel('request');
    }
}
