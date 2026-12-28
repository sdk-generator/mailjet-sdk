<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputSenderstatistics extends DTO
{
    public int $BlockedCount;

    public int $BouncedCount;

    public int $ClickedCount;

    public int $DeferredCount;

    public int $DeliveredCount;

    public int $HardBouncedCount;

    public string $LastActivityAt;

    public int $OpenedCount;

    public int $PreQueuedCount;

    public int $ProcessedCount;

    public int $QueuedCount;

    public int $SenderID;

    public int $SoftbouncedCount;

    public int $SpamComplaintCount;

    public int $UnsubscribedCount;

    public int $WorkFlowExitedCount;
}
