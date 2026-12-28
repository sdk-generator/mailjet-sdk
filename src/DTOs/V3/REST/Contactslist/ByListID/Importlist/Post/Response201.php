<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contactslist\ByListID\Importlist\Post;

use \MailjetSDK\Collections\ActionIDContactslistImportListArray;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public ActionIDContactslistImportListArray $Data;

    public int $Total;
}
