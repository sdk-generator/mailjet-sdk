<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\OutputContactManagemanycontacts\ContactsLists;

use \MailjetSDK\Enums\Action;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public Action $Action;

    public int $ListID;
}
