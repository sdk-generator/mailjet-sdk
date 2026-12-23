<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputGraphstatistics extends DTO
{
    public int $BlockedCount;

    public int $BouncedCount;

    public int $ClickedCount;

    public int $DeferredCount;

    public int $DeliveredCount;

    public int $HardbouncedCount;

    public int $OpenedCount;

    public int $ProcessedCount;

    public int $QueuedCount;

    public string $RefTimestamp;

    public int $SendtimeStart;

    public int $SoftbouncedCount;

    public int $SpamcomplaintCount;

    public int $UnsubscribedCount;
}
