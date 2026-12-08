<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Messagestatistics;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'CampaignID' => 'CampaignID',
            'ContactEmail' => 'ContactEmail',
            'ContactID' => 'ContactID',
            'ContactListID' => 'ContactListID',
            'ContactsList' => 'ContactsList',
            'CustomCampaign' => 'CustomCampaign',
            'From' => 'From',
            'FromDomain' => 'FromDomain',
            'FromID' => 'FromID',
            'FromTS' => 'FromTS',
            'FromType' => 'FromType',
            'IsDeleted' => 'IsDeleted',
            'IsNewsletterTool' => 'IsNewsletterTool',
            'IsStarred' => 'IsStarred',
            'MessageStatus' => 'MessageStatus',
            'Period' => 'Period',
            'ProcessTotalClicksCount' => 'ProcessTotalClicksCount',
            'ProcessTotalOpensCount' => 'ProcessTotalOpensCount',
            'ToTS' => 'ToTS',
        ],
    ];

    public ?int $CampaignID;
    public ?string $ContactEmail;
    public ?int $ContactID;
    public ?int $ContactListID;
    public ?int $ContactsList;
    public ?string $CustomCampaign;
    public ?string $From;
    public ?string $FromDomain;
    public ?int $FromID;
    public ?string $FromTS;
    public ?int $FromType;
    public ?bool $IsDeleted;
    public ?bool $IsNewsletterTool;
    public ?bool $IsStarred;
    public ?int $MessageStatus;
    public ?string $Period;
    public ?bool $ProcessTotalClicksCount;
    public ?bool $ProcessTotalOpensCount;
    public ?string $ToTS;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $CampaignID = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ContactEmail = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $ContactID = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $ContactListID = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $ContactsList = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $CustomCampaign = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $From = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $FromDomain = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $FromID = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $FromTS = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $FromType = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsDeleted = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsNewsletterTool = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsStarred = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $MessageStatus = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Period = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $ProcessTotalClicksCount = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $ProcessTotalOpensCount = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ToTS = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($CampaignID !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->CampaignID = $CampaignID;
        }
        if ($ContactEmail !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ContactEmail = $ContactEmail;
        }
        if ($ContactID !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ContactID = $ContactID;
        }
        if ($ContactListID !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ContactListID = $ContactListID;
        }
        if ($ContactsList !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ContactsList = $ContactsList;
        }
        if ($CustomCampaign !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->CustomCampaign = $CustomCampaign;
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
        if ($IsStarred !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IsStarred = $IsStarred;
        }
        if ($MessageStatus !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->MessageStatus = $MessageStatus;
        }
        if ($Period !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Period = $Period;
        }
        if ($ProcessTotalClicksCount !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ProcessTotalClicksCount = $ProcessTotalClicksCount;
        }
        if ($ProcessTotalOpensCount !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ProcessTotalOpensCount = $ProcessTotalOpensCount;
        }
        if ($ToTS !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ToTS = $ToTS;
        }
        $this->validateLevel('request');
    }
}
