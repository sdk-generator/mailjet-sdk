<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Campaignoverview;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'All' => 'All',
            'Archived' => 'Archived',
            'Drafts' => 'Drafts',
            'ID' => 'ID',
            'IDType' => 'IDType',
            'Programmed' => 'Programmed',
            'Sent' => 'Sent',
            'Starred' => 'Starred',
            'Subject' => 'Subject',
        ],
    ];

    public ?bool $All;
    public ?bool $Archived;
    public ?bool $Drafts;
    public ?int $ID;
    public ?string $IDType;
    public ?bool $Programmed;
    public ?bool $Sent;
    public ?bool $Starred;
    public ?string $Subject;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $All = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Archived = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Drafts = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $ID = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $IDType = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Programmed = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Sent = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Starred = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Subject = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($All !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->All = $All;
        }
        if ($Archived !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Archived = $Archived;
        }
        if ($Drafts !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Drafts = $Drafts;
        }
        if ($ID !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ID = $ID;
        }
        if ($IDType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->IDType = $IDType;
        }
        if ($Programmed !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Programmed = $Programmed;
        }
        if ($Sent !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Sent = $Sent;
        }
        if ($Starred !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Starred = $Starred;
        }
        if ($Subject !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Subject = $Subject;
        }
        $this->validateLevel('request');
    }
}
