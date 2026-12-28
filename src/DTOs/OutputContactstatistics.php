<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputContactstatistics extends DTO
{
    public int $BlockedCount;

    public int $BouncedCount;

    public int $ClickedCount;

    public int $ContactID;

    public int $DeferredCount;

    public int $DeliveredCount;

    public int $HardbouncedCount;

    public string $LastActivityAt;

    public int $MarketingContacts;

    public int $OpenedCount;

    public int $ProcessedCount;

    public int $QueuedCount;

    public int $SoftbouncedCount;

    public int $SpamComplaintCount;

    public int $UnsubscribedCount;

    public int $UserMarketingContacts;

    public int $WorkFlowExitedCount;
}
