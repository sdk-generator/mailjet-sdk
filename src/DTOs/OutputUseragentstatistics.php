<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputUseragentstatistics extends DTO
{
    public int $Count;

    public int $DistinctCount;

    public string $Platform;

    public string $UserAgent;
}
