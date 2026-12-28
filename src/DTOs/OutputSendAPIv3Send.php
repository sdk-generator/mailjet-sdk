<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputSendAPIv3Send extends DTO
{
    public string $Email;

    public int $MessageID;

    public string $MessageUUID;
}
