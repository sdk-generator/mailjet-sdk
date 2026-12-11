<?php

declare(strict_types=1);

namespace MailjetSDK\Collections\NewContactslistManageManyContacts;

/** @extends \TypedArray\TypedArray<\MailjetSDK\DTOs\NewContactslistManageManyContacts\ContactsDTO> */
final class ContactsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MailjetSDK\DTOs\NewContactslistManageManyContacts\ContactsDTO::class;
}
