<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewContactslistManageContact extends DTO
{
    public string $Name;

    public stdClass $Properties;

    #[Required]
    public string $Action;

    #[Required]
    public string $Email;
}
