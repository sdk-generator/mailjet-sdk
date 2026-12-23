<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputMessagestatistics extends DTO
{
    public float $AverageClickDelay;

    public float $AverageClickedCount;

    public float $AverageOpenDelay;

    public float $AverageOpenedCount;

    public int $BlockedCount;

    public int $BouncedCount;

    public int $CampaignCount;

    public int $ClickedCount;

    public int $DeferredCount;

    public int $DeliveredCount;

    public int $HardbouncedCount;

    public int $OpenedCount;

    public int $ProcessedCount;

    public int $QueuedCount;

    public int $SoftbouncedCount;

    public int $SpamComplaintCount;

    public int $TotalClicksCount;

    public int $TotalOpensCount;

    public int $TransactionalCount;

    public int $UnsubscribedCount;
}
