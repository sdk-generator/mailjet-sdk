<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\OutputContactslistManageManyContacts\ContactsLists;

use \MailjetSDK\Enums\OutputContactslistManageManyContacts\ContactsLists\ItemAction;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public ItemAction $Action;

    public int $ListID;
}
