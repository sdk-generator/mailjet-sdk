<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \MailjetSDK\Collections\{NewContactManagemanycontactsContacts, NewContactManagemanycontactsContactsLists};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewContactManagemanycontacts extends DTO
{
    #[Required]
    public NewContactManagemanycontactsContacts $Contacts;

    public NewContactManagemanycontactsContactsLists $ContactsLists;
}
