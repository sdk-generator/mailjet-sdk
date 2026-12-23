<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3ApikeyQueryParams extends DTO
{
    public string $APIKey;

    public bool $IsActive;

    public bool $IsMaster;

    public int $Limit;

    public string $Name;

    public int $Offset;

    public string $Sort;

    public bool $countOnly;
}
