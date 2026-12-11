<?php

declare(strict_types=1);

namespace MailjetSDK\DTOs\PutV3;

final class TemplateIdDetailcontentPathParams extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'template_ID',
    ];

    /**
     * A combination of the `OwnerType` and user-selected name for the template you want to update the contents of, separated with a vertial line. E.g. `user|Weekly Newsletter`. Can be used as an alternative to `template_ID`.
     */
    #[\SDKGenerator\Runtime\Wire('Owner_Type|Template_Name')]
    public string $Owner_TypeTemplate_Name;
    /**
     * Unique numeric ID for the template you want to update the contents of.
     */
    public int $template_ID;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'Owner_Type|Template_Name' => is_string($value) ? $this->Owner_TypeTemplate_Name = $value : parent::assignMember($name, $value),
            'template_ID' => is_int($value) ? $this->template_ID = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
