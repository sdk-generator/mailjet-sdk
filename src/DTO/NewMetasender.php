<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewMetasender extends DTO
{
    public string $Description;

    #[Required]
    public string $Email;
}
