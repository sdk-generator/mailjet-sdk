<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateApikey extends DTO
{
    public string $ACL;

    public bool $IsActive;

    public string $Name;
}
