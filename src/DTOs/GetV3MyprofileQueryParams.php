<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3MyprofileQueryParams extends DTO
{
    public int $Limit;

    public int $Offset;

    public string $Sort;

    public int $User;

    public bool $countOnly;
}
