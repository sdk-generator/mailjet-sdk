<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contactslist\ByListID\Managemanycontacts\Post;

use \MailjetSDK\Collections\ActionIDContactslistManageManyContactsArray;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public ActionIDContactslistManageManyContactsArray $Data;

    public int $Total;
}
