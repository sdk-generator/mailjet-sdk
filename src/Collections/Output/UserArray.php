<?php

declare(strict_types=1);

namespace MailjetSDK\Collections\Output;

/** @extends \TypedArray\TypedArray<\MailjetSDK\DTOs\Output\User> */
final class UserArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MailjetSDK\DTOs\Output\User::class;
}
