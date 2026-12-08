<?php

declare(strict_types=1);

namespace MailjetSDK\Params\Query\V3\REST\Contactslistsignup;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'Contact' => 'Contact',
            'ContactsList' => 'ContactsList',
            'Domain' => 'Domain',
            'Email' => 'Email',
            'LocalPart' => 'LocalPart',
            'MaxConfirmAt' => 'MaxConfirmAt',
            'MaxSignupAt' => 'MaxSignupAt',
            'MinConfirmAt' => 'MinConfirmAt',
            'MinSignupAt' => 'MinSignupAt',
            'SignupIp' => 'SignupIp',
            'Source' => 'Source',
            'SourceID' => 'SourceID',
        ],
    ];

    public ?int $Contact;
    public ?int $ContactsList;
    public ?string $Domain;
    public ?string $Email;
    public ?string $LocalPart;
    public ?int $MaxConfirmAt;
    public ?int $MaxSignupAt;
    public ?int $MinConfirmAt;
    public ?int $MinSignupAt;
    public ?string $SignupIp;
    public ?string $Source;
    public ?int $SourceID;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $Contact = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $ContactsList = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Domain = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Email = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $LocalPart = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $MaxConfirmAt = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $MaxSignupAt = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $MinConfirmAt = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $MinSignupAt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $SignupIp = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Source = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $SourceID = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($Contact !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Contact = $Contact;
        }
        if ($ContactsList !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ContactsList = $ContactsList;
        }
        if ($Domain !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Domain = $Domain;
        }
        if ($Email !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Email = $Email;
        }
        if ($LocalPart !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->LocalPart = $LocalPart;
        }
        if ($MaxConfirmAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->MaxConfirmAt = $MaxConfirmAt;
        }
        if ($MaxSignupAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->MaxSignupAt = $MaxSignupAt;
        }
        if ($MinConfirmAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->MinConfirmAt = $MinConfirmAt;
        }
        if ($MinSignupAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->MinSignupAt = $MinSignupAt;
        }
        if ($SignupIp !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->SignupIp = $SignupIp;
        }
        if ($Source !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Source = $Source;
        }
        if ($SourceID !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->SourceID = $SourceID;
        }
        $this->validateLevel('request');
    }
}
