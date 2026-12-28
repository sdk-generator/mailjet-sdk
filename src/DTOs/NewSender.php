<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewSender extends DTO
{
    public string $EmailType;

    public bool $IsDefaultSender;

    public string $Name;

    #[Required]
    public string $Email;
}
