<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Listrecipientstatistics;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'Blocked' => 'Blocked',
            'Bounced' => 'Bounced',
            'Click' => 'Click',
            'Contact' => 'Contact',
            'ContactsList' => 'ContactsList',
            'IsExcludedFromCampaigns' => 'IsExcludedFromCampaigns',
            'IsUnsubscribed' => 'IsUnsubscribed',
            'LastActivityAt' => 'LastActivityAt',
            'MaxLastActivityAt' => 'MaxLastActivityAt',
            'MaxUnsubscribedAt' => 'MaxUnsubscribedAt',
            'MinLastActivityAt' => 'MinLastActivityAt',
            'MinUnsubscribedAt' => 'MinUnsubscribedAt',
            'Open' => 'Open',
            'Queued' => 'Queued',
            'Sent' => 'Sent',
            'ShowExtraData' => 'ShowExtraData',
            'Spam' => 'Spam',
            'TimeZone' => 'TimeZone',
            'Unsubscribed' => 'Unsubscribed',
        ],
    ];

    public ?bool $Blocked;
    public ?bool $Bounced;
    public ?bool $Click;
    public ?int $Contact;
    public ?int $ContactsList;
    public ?bool $IsExcludedFromCampaigns;
    public ?bool $IsUnsubscribed;
    public ?string $LastActivityAt;
    public ?string $MaxLastActivityAt;
    public ?string $MaxUnsubscribedAt;
    public ?string $MinLastActivityAt;
    public ?string $MinUnsubscribedAt;
    public ?bool $Open;
    public ?bool $Queued;
    public ?bool $Sent;
    public ?bool $ShowExtraData;
    public ?bool $Spam;
    public ?string $TimeZone;
    public ?bool $Unsubscribed;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $Blocked = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Bounced = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Click = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $Contact = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $ContactsList = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsExcludedFromCampaigns = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsUnsubscribed = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $LastActivityAt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $MaxLastActivityAt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $MaxUnsubscribedAt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $MinLastActivityAt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $MinUnsubscribedAt = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Open = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Queued = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Sent = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $ShowExtraData = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Spam = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $TimeZone = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Unsubscribed = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($Blocked !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Blocked = $Blocked;
        }
        if ($Bounced !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Bounced = $Bounced;
        }
        if ($Click !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Click = $Click;
        }
        if ($Contact !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Contact = $Contact;
        }
        if ($ContactsList !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ContactsList = $ContactsList;
        }
        if ($IsExcludedFromCampaigns !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IsExcludedFromCampaigns = $IsExcludedFromCampaigns;
        }
        if ($IsUnsubscribed !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IsUnsubscribed = $IsUnsubscribed;
        }
        if ($LastActivityAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->LastActivityAt = $LastActivityAt;
        }
        if ($MaxLastActivityAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->MaxLastActivityAt = $MaxLastActivityAt;
        }
        if ($MaxUnsubscribedAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->MaxUnsubscribedAt = $MaxUnsubscribedAt;
        }
        if ($MinLastActivityAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->MinLastActivityAt = $MinLastActivityAt;
        }
        if ($MinUnsubscribedAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->MinUnsubscribedAt = $MinUnsubscribedAt;
        }
        if ($Open !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Open = $Open;
        }
        if ($Queued !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Queued = $Queued;
        }
        if ($Sent !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Sent = $Sent;
        }
        if ($ShowExtraData !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ShowExtraData = $ShowExtraData;
        }
        if ($Spam !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Spam = $Spam;
        }
        if ($TimeZone !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->TimeZone = $TimeZone;
        }
        if ($Unsubscribed !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Unsubscribed = $Unsubscribed;
        }
        $this->validateLevel('request');
    }
}
