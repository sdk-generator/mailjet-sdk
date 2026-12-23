<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \MailjetSDK\Collections\NewContactslistManageManyContactsContacts;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewContactslistManageManyContacts extends DTO
{
    #[Required]
    public string $Action;

    #[Required]
    public NewContactslistManageManyContactsContacts $Contacts;
}
