<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Useragentstatistics;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'CampaignID' => 'CampaignID',
            'ContactsList' => 'ContactsList',
            'CustomCampaign' => 'CustomCampaign',
            'Event' => 'Event',
            'ExcludePlatform' => 'ExcludePlatform',
            'From' => 'From',
            'FromDomain' => 'FromDomain',
            'FromID' => 'FromID',
            'FromTS' => 'FromTS',
            'FromType' => 'FromType',
            'IsDeleted' => 'IsDeleted',
            'IsNewsletterTool' => 'IsNewsletterTool',
            'IsStarred' => 'IsStarred',
            'Period' => 'Period',
            'Platform' => 'Platform',
            'ToTS' => 'ToTS',
        ],
    ];

    public ?int $CampaignID;
    public ?int $ContactsList;
    public ?string $CustomCampaign;
    public ?string $Event;
    public ?string $ExcludePlatform;
    public ?string $From;
    public ?string $FromDomain;
    public ?int $FromID;
    public ?string $FromTS;
    public ?int $FromType;
    public ?bool $IsDeleted;
    public ?bool $IsNewsletterTool;
    public ?bool $IsStarred;
    public ?string $Period;
    public ?string $Platform;
    public ?string $ToTS;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $CampaignID = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $ContactsList = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $CustomCampaign = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Event = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ExcludePlatform = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $From = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $FromDomain = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $FromID = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $FromTS = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $FromType = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsDeleted = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsNewsletterTool = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsStarred = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Period = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Platform = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ToTS = \SDKGenerator\Runtime\Omitted::Value)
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
        if ($Event !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Event = $Event;
        }
        if ($ExcludePlatform !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ExcludePlatform = $ExcludePlatform;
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
        if ($Period !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Period = $Period;
        }
        if ($Platform !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Platform = $Platform;
        }
        if ($ToTS !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ToTS = $ToTS;
        }
        $this->validateLevel('request');
    }
}
