<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Campaigngraphstatistics\ByCampaignID;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'Click' => 'Click',
            'Open' => 'Open',
            'Range' => 'Range',
            'Spam' => 'Spam',
            'Unsub' => 'Unsub',
        ],
    ];

    public ?bool $Click;
    public ?bool $Open;
    public ?string $Range;
    public ?bool $Spam;
    public ?bool $Unsub;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $Click = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Open = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Range = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Spam = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $Unsub = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($Click !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Click = $Click;
        }
        if ($Open !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Open = $Open;
        }
        if ($Range !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Range = $Range;
        }
        if ($Spam !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Spam = $Spam;
        }
        if ($Unsub !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Unsub = $Unsub;
        }
        $this->validateLevel('request');
    }
}
