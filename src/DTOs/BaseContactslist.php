<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class BaseContactslist extends DTO
{
    public bool $IsDeleted;

    public string $Name;
}
