<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\NewContactManagecontactslists\ContactsLists;

use \MailjetSDK\Enums\Action;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public Action $Action;

    #[Required]
    public int $ListID;
}
