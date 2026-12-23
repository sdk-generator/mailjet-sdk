<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class BaseContactslistManageContact extends DTO
{
    public string $Name;

    public stdClass $Properties;
}
