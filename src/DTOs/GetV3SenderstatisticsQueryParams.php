<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3SenderstatisticsQueryParams extends DTO
{
    public string $Domain;

    public string $Email;

    public int $Limit;

    public int $Offset;

    public int $Sender;

    public string $Sort;

    public bool $countOnly;
}
