<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3DnsQueryParams extends DTO
{
    public bool $IsCheckInProgress;

    public bool $IsSenderIdentified;

    public bool $IsYahooFBL;

    public int $Limit;

    public string $MaxLastCheckAt;

    public string $MinLastCheckAt;

    public int $Offset;

    public string $SPFStatus;

    public string $Sort;

    public bool $countOnly;
}
