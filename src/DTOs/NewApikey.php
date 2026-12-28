<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewApikey extends DTO
{
    public string $ACL;

    public bool $IsActive;

    #[Required]
    public string $Name;
}
