<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputUser extends DTO
{
    public string $ACL;

    public string $Email;

    public string $LastLoginAt;

    public string $Locale;

    public string $Timezone;

    public string $CreatedAt;

    public string $FirstIp;

    public int $ID;

    public string $LastIp;

    public int $MaxAllowedAPIKeys;

    public string $Username;

    public string $WarnedRatelimitAt;
}
