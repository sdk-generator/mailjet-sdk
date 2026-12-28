<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class OutputApikey extends DTO
{
    public string $ACL;

    public bool $IsActive;

    public string $APIKey;

    public string $CreatedAt;

    public int $ID;

    public bool $IsMaster;

    public string $Name;

    public int $QuarantineValue;

    public stdClass $Runlevel;

    public string $SecretKey;

    public bool $Skipspamd;

    public string $TrackHost;

    public int $UserID;
}
