<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3ContactmetadataQueryParams extends DTO
{
    public string $DataType;

    public int $Limit;

    public string $Namespace;

    public int $Offset;

    public string $Sort;

    public bool $countOnly;
}
