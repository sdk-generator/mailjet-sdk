<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \MailjetSDK\Collections\OutputContactManagemanycontactsContactsLists;
use \SDKRuntime\Models\DTO;

final class OutputContactManagemanycontacts extends DTO
{
    public OutputContactManagemanycontactsContactsLists $ContactsLists;

    public int $Count;

    public string $Error;

    public string $ErrorFile;

    public string $JobEnd;

    public string $JobStart;

    public string $Status;
}
