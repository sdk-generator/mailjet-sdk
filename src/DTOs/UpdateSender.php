<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateSender extends DTO
{
    public string $EmailType;

    public bool $IsDefaultSender;

    public string $Name;
}
