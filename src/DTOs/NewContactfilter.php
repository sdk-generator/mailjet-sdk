<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewContactfilter extends DTO
{
    public string $Description;

    #[Required]
    public string $Expression;

    #[Required]
    public string $Name;
}
