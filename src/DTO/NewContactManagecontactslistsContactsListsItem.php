<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Enums\Action;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewContactManagecontactslistsContactsListsItem extends DTO
{
    #[Required]
    public Action $Action;

    #[Required]
    public int $ListID;
}
