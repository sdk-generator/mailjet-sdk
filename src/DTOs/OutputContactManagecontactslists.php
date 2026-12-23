<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \MailjetSDK\Collections\OutputContactManagecontactslistsContactsLists;
use \SDKRuntime\Models\DTO;

final class OutputContactManagecontactslists extends DTO
{
    public OutputContactManagecontactslistsContactsLists $ContactsLists;
}
