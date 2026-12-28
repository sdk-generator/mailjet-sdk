<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contactslist\ByListID\Managecontact\Post;

use \MailjetSDK\Collections\OutputContactslistManageContactArray;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public OutputContactslistManageContactArray $Data;

    public int $Total;
}
