<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3ContactfilterQueryParams extends DTO
{
    public int $Limit;

    public int $Offset;

    public bool $ShowDeleted;

    public string $Sort;

    public string $Status;

    public bool $countOnly;
}
