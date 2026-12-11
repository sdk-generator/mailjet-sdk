<?php

declare(strict_types=1);

namespace MailjetSDK\DTOs\GetV3;

final class ContactmetadataIdPathParams extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'contactmetadata_ID',
    ];

    /**
     * A combination of the `NameSpace` and user-selected name for the metadata object you want to retrieve, separated with a vertial line. E.g. `static|age`. Can be used as an alternative to `contactmetadata_ID`.
     */
    #[\SDKGenerator\Runtime\Wire('NameSpace|contactmetadata_name')]
    public string $NameSpaceContactmetadata_name;
    /**
     * Unique numeric ID for the metadata object you want to retrieve.
     */
    public int $contactmetadata_ID;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'NameSpace|contactmetadata_name' => is_string($value) ? $this->NameSpaceContactmetadata_name = $value : parent::assignMember($name, $value),
            'contactmetadata_ID' => is_int($value) ? $this->contactmetadata_ID = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
