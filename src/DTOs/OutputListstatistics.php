<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputListstatistics extends DTO
{
    public int $ActiveCount;

    public int $ActiveExcludedSubscriberCount;

    public int $ActiveUnsubscribedCount;

    public int $BlockedCount;

    public int $BouncedCount;

    public int $ClickedCount;

    public string $CreatedAt;

    public int $DeferredCount;

    public int $DeliveredCount;

    public int $ExcludedSubscriberCount;

    public int $HardbouncedCount;

    public int $ID;

    public bool $IsDeleted;

    public string $LastActivityAt;

    public string $Name;

    public int $OpenedCount;

    public int $PreQueuedCount;

    public int $ProcessedCount;

    public int $QueuedCount;

    public int $SoftbouncedCount;

    public int $SpamComplaintCount;

    public int $SubscriberCount;

    public int $UnsubscribedCount;

    public int $WorkFlowExitedCount;
}
