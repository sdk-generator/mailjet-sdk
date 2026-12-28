<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3UserQueryParams extends DTO
{
    public bool $IsActivated;

    public int $Limit;

    public string $NewEmail;

    public int $Offset;

    public string $Sort;

    public string $UserName;

    public bool $countOnly;
}
