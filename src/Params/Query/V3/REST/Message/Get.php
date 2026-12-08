<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Message;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'Campaign' => 'Campaign',
            'Contact' => 'Contact',
            'CustomID' => 'CustomID',
            'Destination' => 'Destination',
            'FromTS' => 'FromTS',
            'FromType' => 'FromType',
            'MessageState' => 'MessageState',
            'MessageStatus' => 'MessageStatus',
            'PlanSubscription' => 'PlanSubscription',
            'SenderID' => 'SenderID',
            'ShowContactAlt' => 'ShowContactAlt',
            'ShowCustomID' => 'ShowCustomID',
            'ShowSubject' => 'ShowSubject',
            'ToTS' => 'ToTS',
        ],
    ];

    public ?int $Campaign;
    public ?int $Contact;
    public ?string $CustomID;
    public ?int $Destination;
    public ?string $FromTS;
    public ?int $FromType;
    public ?int $MessageState;
    public ?int $MessageStatus;
    public ?int $PlanSubscription;
    public ?int $SenderID;
    public ?bool $ShowContactAlt;
    public ?bool $ShowCustomID;
    public ?bool $ShowSubject;
    public ?string $ToTS;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $Campaign = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $Contact = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $CustomID = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $Destination = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $FromTS = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $FromType = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $MessageState = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $MessageStatus = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $PlanSubscription = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $SenderID = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $ShowContactAlt = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $ShowCustomID = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $ShowSubject = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ToTS = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($Campaign !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Campaign = $Campaign;
        }
        if ($Contact !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Contact = $Contact;
        }
        if ($CustomID !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->CustomID = $CustomID;
        }
        if ($Destination !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Destination = $Destination;
        }
        if ($FromTS !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->FromTS = $FromTS;
        }
        if ($FromType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->FromType = $FromType;
        }
        if ($MessageState !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->MessageState = $MessageState;
        }
        if ($MessageStatus !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->MessageStatus = $MessageStatus;
        }
        if ($PlanSubscription !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->PlanSubscription = $PlanSubscription;
        }
        if ($SenderID !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->SenderID = $SenderID;
        }
        if ($ShowContactAlt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ShowContactAlt = $ShowContactAlt;
        }
        if ($ShowCustomID !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ShowCustomID = $ShowCustomID;
        }
        if ($ShowSubject !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ShowSubject = $ShowSubject;
        }
        if ($ToTS !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ToTS = $ToTS;
        }
        $this->validateLevel('request');
    }
}
