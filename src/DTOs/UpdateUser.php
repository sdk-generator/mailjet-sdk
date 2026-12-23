<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateUser extends DTO
{
    public string $ACL;

    public string $Email;

    public string $LastLoginAt;

    public string $Locale;

    public string $Timezone;

    public string $LastIp;

    public string $Username;
}
