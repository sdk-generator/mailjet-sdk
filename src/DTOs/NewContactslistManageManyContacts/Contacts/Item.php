<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\NewContactslistManageManyContacts\Contacts;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public string $Email;

    public bool $IsExcludedFromCampaigns;

    public string $Name;

    public stdClass $Properties;
}
