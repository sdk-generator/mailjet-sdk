<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputDomainstatistics extends DTO
{
    public int $BlockedCount;

    public int $BouncedCount;

    public int $ClickedCount;

    public int $DeliveredCount;

    public string $Domain;

    public int $ID;

    public int $OpenedCount;

    public int $ProcessedCount;

    public int $QueuedCount;

    public int $SpamComplaintCount;

    public int $UnsubscribedCount;
}
