<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Enums\Action;
use \SDKRuntime\Models\DTO;

final class OutputContactManagecontactslistsContactsListsItem extends DTO
{
    public Action $Action;

    public int $ListID;
}
