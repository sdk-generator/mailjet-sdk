<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3MetasenderQueryParams extends DTO
{
    public int $DNS;

    public int $Limit;

    public int $Offset;

    public string $Sort;

    public bool $countOnly;
}
