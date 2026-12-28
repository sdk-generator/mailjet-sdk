<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contactslist\ByListID\Managemanycontacts\ByJobID\Get;

use \MailjetSDK\Collections\OutputContactslistManageManyContactsArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputContactslistManageManyContactsArray $Data;

    public int $Total;
}
