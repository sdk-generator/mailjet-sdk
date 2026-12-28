<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \MailjetSDK\Collections\NewContactManagemanycontacts\{Contacts, ContactsLists};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewContactManagemanycontacts extends DTO
{
    #[Required]
    public Contacts $Contacts;

    public ContactsLists $ContactsLists;
}
