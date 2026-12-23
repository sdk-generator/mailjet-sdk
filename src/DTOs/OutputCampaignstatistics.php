<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class OutputCampaignstatistics extends DTO
{
    public stdClass $AXTestingID;

    public int $BlockedCount;

    public int $BouncedCount;

    public int $CampaignID;

    public bool $CampaignIsStarred;

    public string $CampaignSendStartAt;

    public string $CampaignSubject;

    public int $ClickedCount;

    public string $ContactListName;

    public int $DeferredCount;

    public int $DeliveredCount;

    public int $HardbouncedCount;

    public string $LastActivityAt;

    public int $NewsLetterID;

    public int $OpenedCount;

    public int $PreQueuedCount;

    public int $ProcessedCount;

    public int $QueuedCount;

    public string $SegmentName;

    public int $SoftbouncedCount;

    public int $SpamComplaintCount;

    public int $UnsubscribedCount;

    public int $WorkFlowExitedCount;

    public int $WorkflowID;
}
