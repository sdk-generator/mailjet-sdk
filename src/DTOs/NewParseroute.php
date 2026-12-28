<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewParseroute extends DTO
{
    public int $APIKeyID;

    public string $Email;

    #[Required]
    public string $Url;
}
