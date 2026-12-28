<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3EventcallbackurlQueryParams extends DTO
{
    public bool $Backup;

    public int $EventType;

    public int $Limit;

    public int $Offset;

    public string $Sort;

    public string $Status;

    public int $Version;

    public bool $countOnly;
}
