<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\OutputContactManagecontactslists\ContactsLists;

use \MailjetSDK\Enums\OutputContactManagecontactslists\ContactsLists\ItemAction;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public ItemAction $Action;

    public int $ListID;
}
