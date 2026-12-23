<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class OutputContactslistManageContact extends DTO
{
    public string $Name;

    public stdClass $Properties;

    public string $Action;

    public string $Email;
}
