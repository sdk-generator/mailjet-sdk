<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \MailjetSDK\Collections\OutputContactslistManageManyContactsContactsLists;
use \SDKRuntime\Models\DTO;

final class OutputContactslistManageManyContacts extends DTO
{
    public OutputContactslistManageManyContactsContactsLists $ContactsLists;

    public int $Count;

    public string $Error;

    public string $ErrorFile;

    public string $JobEnd;

    public string $JobStart;

    public string $Status;
}
