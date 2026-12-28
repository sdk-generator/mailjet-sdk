<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewContactslist extends DTO
{
    public bool $IsDeleted;

    #[Required]
    public string $Name;
}
