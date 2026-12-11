<?php

declare(strict_types=1);

namespace MailjetSDK\Collections\Action;

/** @extends \TypedArray\TypedArray<\MailjetSDK\DTOs\Action\StatusNewsletterStatus> */
final class StatusNewsletterStatusArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MailjetSDK\DTOs\Action\StatusNewsletterStatus::class;
}
