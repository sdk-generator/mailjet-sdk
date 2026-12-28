<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputEventcallbackurl extends DTO
{
    public string $EventType;

    public bool $IsBackup;

    public string $Status;

    public int $APIKeyID;

    public int $ID;

    public string $Url;

    public int $Version;
}
