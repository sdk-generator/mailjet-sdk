<?php

declare(strict_types=1);

namespace MailjetSDK\Collections\NewContactManagemanycontacts;

/** @extends \TypedArray\TypedArray<\MailjetSDK\DTOs\NewContactManagemanycontacts\ContactsDTO> */
final class ContactsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MailjetSDK\DTOs\NewContactManagemanycontacts\ContactsDTO::class;
}
