<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\OutputContactManagemanycontacts\ContactsLists;

use \MailjetSDK\Enums\OutputContactManagemanycontacts\ContactsLists\ItemAction;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public ItemAction $Action;

    public int $ListID;
}
