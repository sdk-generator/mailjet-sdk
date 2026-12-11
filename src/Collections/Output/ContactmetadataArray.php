<?php

declare(strict_types=1);

namespace MailjetSDK\Collections\Output;

/** @extends \TypedArray\TypedArray<\MailjetSDK\DTOs\Output\Contactmetadata> */
final class ContactmetadataArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MailjetSDK\DTOs\Output\Contactmetadata::class;
}
