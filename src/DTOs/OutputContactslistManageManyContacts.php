<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \MailjetSDK\Collections\OutputContactslistManageManyContacts\ContactsLists;
use \SDKRuntime\Models\DTO;

final class OutputContactslistManageManyContacts extends DTO
{
    public ContactsLists $ContactsLists;

    public int $Count;

    public string $Error;

    public string $ErrorFile;

    public string $JobEnd;

    public string $JobStart;

    public string $Status;
}
