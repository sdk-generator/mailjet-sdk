<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateParseroute extends DTO
{
    public int $APIKeyID;

    public string $Email;

    public string $Url;
}
