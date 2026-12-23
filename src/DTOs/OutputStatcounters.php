<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputStatcounters extends DTO
{
    public int $APIKeyID;

    public int $EventClickDelay;

    public int $EventClickedCount;

    public int $EventOpenDelay;

    public int $EventOpenedCount;

    public int $EventSpamCount;

    public int $EventUnsubscribedCount;

    public int $EventWorkflowExitedCount;

    public int $MessageBlockedCount;

    public int $MessageClickedCount;

    public int $MessageDeferredCount;

    public int $MessageHardBouncedCount;

    public int $MessageOpenedCount;

    public int $MessageQueuedCount;

    public int $MessageSentCount;

    public int $MessageSoftBouncedCount;

    public int $MessageSpamCount;

    public int $MessageUnsubscribedCount;

    public int $MessageWorkFlowExitedCount;

    public int $SourceID;

    public string $Timeslice;

    public int $Total;
}
