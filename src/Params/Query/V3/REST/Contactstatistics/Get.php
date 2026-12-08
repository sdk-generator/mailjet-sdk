<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Contactstatistics;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'Blocked' => 'Blocked',
            'Bounced' => 'Bounced',
            'Click' => 'Click',
            'Deferred' => 'Deferred',
            'Hardbounced' => 'Hardbounced',
            'LastActivityAt' => 'LastActivityAt',
            'MaxLastActivityAt' => 'MaxLastActivityAt',
            'MinLastActivityAt' => 'MinLastActivityAt',
            'Open' => 'Open',
            'Queued' => 'Queued',
            'Recalculate' => 'Recalculate',
            'Sent' => 'Sent',
            'Softbounced' => 'Softbounced',
            'Spam' => 'Spam',
            'Unsubscribed' => 'Unsubscribed',
        ],
    ];

    public ?bool $Blocked;
    public ?bool $Bounced;
    public ?bool $Click;
    public ?bool $Deferred;
    public ?bool $Hardbounced;
    public ?string $LastActivityAt;
    public ?string $MaxLastActivityAt;
    public ?string $MinLastActivityAt;
    public ?bool $Open;
    public ?bool $Queued;
    public ?bool $Recalculate;
    public ?bool $Sent;
    public ?bool $Softbounced;
    public ?bool $Spam;
    public ?bool $Unsubscribed;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $Blocked = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Bounced = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Click = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Deferred = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Hardbounced = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $LastActivityAt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $MaxLastActivityAt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $MinLastActivityAt = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Open = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Queued = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Recalculate = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Sent = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Softbounced = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Spam = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Unsubscribed = \SDKGenerator\Runtime\Omitted::Value)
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
        if ($Deferred !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Deferred = $Deferred;
        }
        if ($Hardbounced !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Hardbounced = $Hardbounced;
        }
        if ($LastActivityAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->LastActivityAt = $LastActivityAt;
        }
        if ($MaxLastActivityAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->MaxLastActivityAt = $MaxLastActivityAt;
        }
        if ($MinLastActivityAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->MinLastActivityAt = $MinLastActivityAt;
        }
        if ($Open !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Open = $Open;
        }
        if ($Queued !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Queued = $Queued;
        }
        if ($Recalculate !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Recalculate = $Recalculate;
        }
        if ($Sent !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Sent = $Sent;
        }
        if ($Softbounced !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Softbounced = $Softbounced;
        }
        if ($Spam !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Spam = $Spam;
        }
        if ($Unsubscribed !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Unsubscribed = $Unsubscribed;
        }
        $this->validateLevel('request');
    }
}
