<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ArrayNewsletterTestRecipients extends DTO
{
    #[Required]
    public string $Email;

    public string $Name;
}
