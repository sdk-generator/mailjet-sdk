<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Template;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'Categories' => 'Categories',
            'CategoriesSelectionMethod' => 'CategoriesSelectionMethod',
            'EditMode' => 'EditMode',
            'Name' => 'Name',
            'OwnerType' => 'OwnerType',
            'Purposes' => 'Purposes',
            'PurposesSelectionMethod' => 'PurposesSelectionMethod',
        ],
    ];

    public ?string $Categories;
    public ?string $CategoriesSelectionMethod;
    public ?int $EditMode;
    public ?string $Name;
    public ?string $OwnerType;
    public ?string $Purposes;
    public ?string $PurposesSelectionMethod;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $Categories = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $CategoriesSelectionMethod = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $EditMode = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Name = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $OwnerType = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Purposes = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $PurposesSelectionMethod = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($Categories !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Categories = $Categories;
        }
        if ($CategoriesSelectionMethod !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->CategoriesSelectionMethod = $CategoriesSelectionMethod;
        }
        if ($EditMode !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->EditMode = $EditMode;
        }
        if ($Name !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Name = $Name;
        }
        if ($OwnerType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->OwnerType = $OwnerType;
        }
        if ($Purposes !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Purposes = $Purposes;
        }
        if ($PurposesSelectionMethod !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->PurposesSelectionMethod = $PurposesSelectionMethod;
        }
        $this->validateLevel('request');
    }
}
