<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Campaigndraft;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'AXTesting' => 'AXTesting',
            'Campaign' => 'Campaign',
            'ContactsList' => 'ContactsList',
            'DeliveredAt' => 'DeliveredAt',
            'EditMode' => 'EditMode',
            'IsArchived' => 'IsArchived',
            'IsCampaign' => 'IsCampaign',
            'IsDeleted' => 'IsDeleted',
            'IsHandled' => 'IsHandled',
            'IsStarred' => 'IsStarred',
            'Modified' => 'Modified',
            'NewsLetterTemplate' => 'NewsLetterTemplate',
            'Segmentation' => 'Segmentation',
            'Status' => 'Status',
            'Subject' => 'Subject',
            'Template' => 'Template',
        ],
    ];

    public ?int $AXTesting;
    public ?int $Campaign;
    public ?int $ContactsList;
    public ?string $DeliveredAt;
    public ?string $EditMode;
    public ?bool $IsArchived;
    public ?bool $IsCampaign;
    public ?bool $IsDeleted;
    public ?bool $IsHandled;
    public ?bool $IsStarred;
    public ?bool $Modified;
    public ?int $NewsLetterTemplate;
    public ?int $Segmentation;
    public ?int $Status;
    public ?string $Subject;
    public ?int $Template;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $AXTesting = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $Campaign = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $ContactsList = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $DeliveredAt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $EditMode = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsArchived = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsCampaign = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsDeleted = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsHandled = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $IsStarred = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Modified = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $NewsLetterTemplate = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $Segmentation = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $Status = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Subject = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $Template = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($AXTesting !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->AXTesting = $AXTesting;
        }
        if ($Campaign !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Campaign = $Campaign;
        }
        if ($ContactsList !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ContactsList = $ContactsList;
        }
        if ($DeliveredAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->DeliveredAt = $DeliveredAt;
        }
        if ($EditMode !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->EditMode = $EditMode;
        }
        if ($IsArchived !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IsArchived = $IsArchived;
        }
        if ($IsCampaign !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IsCampaign = $IsCampaign;
        }
        if ($IsDeleted !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IsDeleted = $IsDeleted;
        }
        if ($IsHandled !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IsHandled = $IsHandled;
        }
        if ($IsStarred !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IsStarred = $IsStarred;
        }
        if ($Modified !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Modified = $Modified;
        }
        if ($NewsLetterTemplate !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->NewsLetterTemplate = $NewsLetterTemplate;
        }
        if ($Segmentation !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Segmentation = $Segmentation;
        }
        if ($Status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Status = $Status;
        }
        if ($Subject !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Subject = $Subject;
        }
        if ($Template !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Template = $Template;
        }
        $this->validateLevel('request');
    }
}
