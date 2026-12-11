<?php

declare(strict_types=1);

namespace MailjetSDK\Collections\Output\ContactslistManageManyContacts;

/** @extends \TypedArray\TypedArray<\MailjetSDK\DTOs\Output\ContactslistManageManyContacts\ContactsListsDTO> */
final class ContactsListsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MailjetSDK\DTOs\Output\ContactslistManageManyContacts\ContactsListsDTO::class;
}
