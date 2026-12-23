<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3ListstatisticsQueryParams extends DTO
{
    public string $Address;

    public bool $CalcExcludedSubscriber;

    public int $ContactsListID;

    public int $ExcludeID;

    public int $Limit;

    public int $Offset;

    public string $Sort;

    public bool $countOnly;
}
