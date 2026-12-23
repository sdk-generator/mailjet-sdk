<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewEventcallbackurl extends DTO
{
    public string $EventType;

    public bool $IsBackup;

    public string $Status;

    #[Required]
    public string $Url;
}
