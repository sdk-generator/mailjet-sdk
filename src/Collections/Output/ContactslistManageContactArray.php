<?php

declare(strict_types=1);

namespace MailjetSDK\Collections\Output;

/** @extends \TypedArray\TypedArray<\MailjetSDK\DTOs\Output\ContactslistManageContact> */
final class ContactslistManageContactArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MailjetSDK\DTOs\Output\ContactslistManageContact::class;
}
