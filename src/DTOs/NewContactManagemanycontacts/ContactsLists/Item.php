<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\NewContactManagemanycontacts\ContactsLists;

use \MailjetSDK\Enums\NewContactManagemanycontacts\ContactsLists\ItemAction;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public ItemAction $Action;

    #[Required]
    public int $ListID;
}
