<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputParseroute extends DTO
{
    public int $APIKeyID;

    public string $Email;

    public int $ID;

    public string $Url;
}
