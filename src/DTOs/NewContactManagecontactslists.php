<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \MailjetSDK\Collections\NewContactManagecontactslistsContactsLists;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewContactManagecontactslists extends DTO
{
    #[Required]
    public NewContactManagecontactslistsContactsLists $ContactsLists;
}
