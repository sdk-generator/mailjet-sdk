<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputApikeytotals extends DTO
{
    public int $BlockedCount;

    public int $BouncedCount;

    public int $ClickedCount;

    public int $DeferredCount;

    public int $DeliveredCount;

    public int $HardbouncedCount;

    public int $LastActivity;

    public int $OpenedCount;

    public int $ProcessedCount;

    public int $QueuedCount;

    public int $SoftbouncedCount;

    public int $SpamcomplaintCount;

    public int $UnsubscribedCount;

    public int $WorkFlowExitedCount;
}
