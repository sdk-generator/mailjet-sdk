<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputOpenstatistics extends DTO
{
    public int $OpenedCount;

    public float $OpenedDelay;

    public int $ProcessedCount;
}
