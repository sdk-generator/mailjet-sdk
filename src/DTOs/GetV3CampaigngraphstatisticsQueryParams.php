<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3CampaigngraphstatisticsQueryParams extends DTO
{
    public bool $Click;

    public string $IDS;

    public int $Limit;

    public int $Offset;

    public bool $Open;

    public string $Range;

    public string $Sort;

    public bool $Spam;

    public bool $Unsub;

    public bool $countOnly;
}
