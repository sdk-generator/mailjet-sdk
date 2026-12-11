<?php

declare(strict_types=1);

namespace MailjetSDK\Collections;

/** @extends \TypedArray\TypedArray<\MailjetSDK\Enums\PurposesEnum> */
final class PurposesEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MailjetSDK\Enums\PurposesEnum::class;
}
