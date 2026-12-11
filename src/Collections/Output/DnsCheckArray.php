<?php

declare(strict_types=1);

namespace MailjetSDK\Collections\Output;

/** @extends \TypedArray\TypedArray<\MailjetSDK\DTOs\Output\DnsCheck> */
final class DnsCheckArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MailjetSDK\DTOs\Output\DnsCheck::class;
}
