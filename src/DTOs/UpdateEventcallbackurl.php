<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateEventcallbackurl extends DTO
{
    public string $EventType;

    public bool $IsBackup;

    public string $Status;

    public string $Url;
}
