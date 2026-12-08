<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Campaignstatistics;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'AXTesting' => 'AXTesting',
            'Blocked' => 'Blocked',
            'Bounced' => 'Bounced',
            'Click' => 'Click',
            'ContactsList' => 'ContactsList',
            'Deferred' => 'Deferred',
            'FromTS' => 'FromTS',
            'FromType' => 'FromType',
            'GroupAX' => 'GroupAX',
            'Hardbounced' => 'Hardbounced',
            'IsDeleted' => 'IsDeleted',
            'IsStarred' => 'IsStarred',
            'LastActivityAt' => 'LastActivityAt',
            'MaxLastActivityAt' => 'MaxLastActivityAt',
            'MinLastActivityAt' => 'MinLastActivityAt',
            'NewsLetter' => 'NewsLetter',
            'Open' => 'Open',
            'Queued' => 'Queued',
            'Segmentation' => 'Segmentation',
            'Sender' => 'Sender',
            'Sent' => 'Sent',
            'ShowExtraData' => 'ShowExtraData',
            'Softbounced' => 'Softbounced',
            'Spam' => 'Spam',
            'Subject' => 'Subject',
            'ToTS' => 'ToTS',
            'Unsubscribed' => 'Unsubscribed',
            'WorkflowID' => 'WorkflowID',
        ],
    ];

    public ?int $AXTesting;
    public ?bool $Blocked;
    public ?bool $Bounced;
    public ?bool $Click;
    public ?int $ContactsList;
    public ?bool $Deferred;
    public ?string $FromTS;
    public ?int $FromType;
    public ?bool $GroupAX;
    public ?bool $Hardbounced;
    public ?bool $IsDeleted;
    public ?bool $IsStarred;
    public ?string $LastActivityAt;
    public ?string $MaxLastActivityAt;
    public ?string $MinLastActivityAt;
    public ?int $NewsLetter;
    public ?bool $Open;
    public ?bool $Queued;
    public ?int $Segmentation;
    public ?int $Sender;
    public ?bool $Sent;
    public ?bool $ShowExtraData;
    public ?bool $Softbounced;
    public ?bool $Spam;
    public ?string $Subject;
    public ?string $ToTS;
    public ?bool $Unsubscribed;
    public ?int $WorkflowID;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $AXTesting = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Blocked = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Bounced = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Click = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $ContactsList = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Deferred = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $FromTS = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $FromType = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $GroupAX = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Hardbounced = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsDeleted = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsStarred = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $LastActivityAt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $MaxLastActivityAt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $MinLastActivityAt = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $NewsLetter = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Open = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Queued = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $Segmentation = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $Sender = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Sent = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $ShowExtraData = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Softbounced = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Spam = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Subject = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ToTS = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Unsubscribed = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $WorkflowID = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($AXTesting !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->AXTesting = $AXTesting;
        }
        if ($Blocked !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Blocked = $Blocked;
        }
        if ($Bounced !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Bounced = $Bounced;
        }
        if ($Click !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Click = $Click;
        }
        if ($ContactsList !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ContactsList = $ContactsList;
        }
        if ($Deferred !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Deferred = $Deferred;
        }
        if ($FromTS !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->FromTS = $FromTS;
        }
        if ($FromType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->FromType = $FromType;
        }
        if ($GroupAX !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->GroupAX = $GroupAX;
        }
        if ($Hardbounced !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Hardbounced = $Hardbounced;
        }
        if ($IsDeleted !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IsDeleted = $IsDeleted;
        }
        if ($IsStarred !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IsStarred = $IsStarred;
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
        if ($NewsLetter !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->NewsLetter = $NewsLetter;
        }
        if ($Open !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Open = $Open;
        }
        if ($Queued !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Queued = $Queued;
        }
        if ($Segmentation !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Segmentation = $Segmentation;
        }
        if ($Sender !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Sender = $Sender;
        }
        if ($Sent !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Sent = $Sent;
        }
        if ($ShowExtraData !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ShowExtraData = $ShowExtraData;
        }
        if ($Softbounced !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Softbounced = $Softbounced;
        }
        if ($Spam !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Spam = $Spam;
        }
        if ($Subject !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Subject = $Subject;
        }
        if ($ToTS !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ToTS = $ToTS;
        }
        if ($Unsubscribed !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Unsubscribed = $Unsubscribed;
        }
        if ($WorkflowID !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->WorkflowID = $WorkflowID;
        }
        $this->validateLevel('request');
    }
}
