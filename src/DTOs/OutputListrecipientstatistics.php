<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \MailjetSDK\Collections\ArrayListrecipientstatisticsDataArray;
use \SDKRuntime\Models\DTO;

final class OutputListrecipientstatistics extends DTO
{
    public int $BlockedCount;

    public int $BouncedCount;

    public int $ClickedCount;

    public ArrayListrecipientstatisticsDataArray $Data;

    public int $DeferredCount;

    public int $DeliveredCount;

    public int $HardbouncedCount;

    public string $LastActivityAt;

    public int $ListRecipientID;

    public int $OpenedCount;

    public int $PreQueuedCount;

    public int $ProcessedCount;

    public int $QueuedCount;

    public int $SoftbouncedCount;

    public int $SpamComplaintCount;

    public int $UnsubscribedCount;

    public int $WorkFlowExitedCount;
}
