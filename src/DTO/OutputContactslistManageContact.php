<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class OutputContactslistManageContact extends DTO
{
    public string $Name;

    public stdClass $Properties;

    public string $Action;

    public string $Email;
}
