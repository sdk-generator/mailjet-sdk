<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3StatcountersQueryParams extends DTO
{
    public string $CounterResolution;

    public string $CounterSource;

    public string $CounterTiming;

    public string $FromTS;

    public int $Limit;

    public int $Offset;

    public string $Sort;

    public int $SourceID;

    public string $ToTS;

    public bool $countOnly;
}
