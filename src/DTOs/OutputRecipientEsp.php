<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputRecipientEsp extends DTO
{
    public int $AttemptedMessagesCount;

    public float $ClickThroughRate;

    public int $ClickedMessagesCount;

    public int $DeferredMessagesCount;

    public float $DeferredRate;

    public int $DeliveredMessagesCount;

    public string $ESPName;

    public int $HardBouncedMessagesCount;

    public float $HardBouncedRate;

    public float $OpenRate;

    public int $OpenedMessagesCount;

    public int $SoftBouncedMessagesCount;

    public float $SoftBouncedRate;

    public int $SpamReportsCount;

    public float $SpamReportsRate;

    public int $UnsubscribedMessagesCount;

    public float $UnsubscribedRate;
}
