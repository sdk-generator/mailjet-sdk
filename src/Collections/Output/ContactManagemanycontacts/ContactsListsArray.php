<?php

declare(strict_types=1);

namespace MailjetSDK\Collections\Output\ContactManagemanycontacts;

/** @extends \TypedArray\TypedArray<\MailjetSDK\DTOs\Output\ContactManagemanycontacts\ContactsListsDTO> */
final class ContactsListsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MailjetSDK\DTOs\Output\ContactManagemanycontacts\ContactsListsDTO::class;
}
