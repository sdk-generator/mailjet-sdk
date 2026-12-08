<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Clickstatistics;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'CampaignID' => 'CampaignID',
            'ContactsList' => 'ContactsList',
            'CustomCampaign' => 'CustomCampaign',
            'EventFromTs' => 'EventFromTs',
            'EventToTs' => 'EventToTs',
            'From' => 'From',
            'FromDomain' => 'FromDomain',
            'FromID' => 'FromID',
            'FromTS' => 'FromTS',
            'FromType' => 'FromType',
            'IsDeleted' => 'IsDeleted',
            'IsNewsletterTool' => 'IsNewsletterTool',
            'MessageID' => 'MessageID',
            'MessageStatus' => 'MessageStatus',
            'Period' => 'Period',
            'ToTS' => 'ToTS',
        ],
    ];

    public ?int $CampaignID;
    public ?int $ContactsList;
    public ?string $CustomCampaign;
    public ?string $EventFromTs;
    public ?string $EventToTs;
    public ?string $From;
    public ?string $FromDomain;
    public ?int $FromID;
    public ?string $FromTS;
    public ?int $FromType;
    public ?bool $IsDeleted;
    public ?bool $IsNewsletterTool;
    public ?int $MessageID;
    public ?int $MessageStatus;
    public ?string $Period;
    public ?string $ToTS;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $CampaignID = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $ContactsList = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $CustomCampaign = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $EventFromTs = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $EventToTs = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $From = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $FromDomain = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $FromID = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $FromTS = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $FromType = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsDeleted = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsNewsletterTool = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $MessageID = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $MessageStatus = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Period = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ToTS = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($CampaignID !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->CampaignID = $CampaignID;
        }
        if ($ContactsList !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ContactsList = $ContactsList;
        }
        if ($CustomCampaign !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->CustomCampaign = $CustomCampaign;
        }
        if ($EventFromTs !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->EventFromTs = $EventFromTs;
        }
        if ($EventToTs !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->EventToTs = $EventToTs;
        }
        if ($From !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->From = $From;
        }
        if ($FromDomain !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->FromDomain = $FromDomain;
        }
        if ($FromID !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->FromID = $FromID;
        }
        if ($FromTS !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->FromTS = $FromTS;
        }
        if ($FromType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->FromType = $FromType;
        }
        if ($IsDeleted !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IsDeleted = $IsDeleted;
        }
        if ($IsNewsletterTool !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IsNewsletterTool = $IsNewsletterTool;
        }
        if ($MessageID !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->MessageID = $MessageID;
        }
        if ($MessageStatus !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->MessageStatus = $MessageStatus;
        }
        if ($Period !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Period = $Period;
        }
        if ($ToTS !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ToTS = $ToTS;
        }
        $this->validateLevel('request');
    }
}
