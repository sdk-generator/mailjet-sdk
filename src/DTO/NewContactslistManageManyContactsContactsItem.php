<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewContactslistManageManyContactsContactsItem extends DTO
{
    #[Required]
    public string $Email;

    public bool $IsExcludedFromCampaigns;

    public string $Name;

    public stdClass $Properties;
}
