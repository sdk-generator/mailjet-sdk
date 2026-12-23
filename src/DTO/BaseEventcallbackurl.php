<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BaseEventcallbackurl extends DTO
{
    public string $EventType;

    public bool $IsBackup;

    public string $Status;
}
