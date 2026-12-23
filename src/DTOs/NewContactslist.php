<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class NewContactslist extends DTO
{
    public bool $IsDeleted;

    public string $Name;
}
