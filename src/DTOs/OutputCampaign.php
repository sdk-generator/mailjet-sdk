<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputCampaign extends DTO
{
    public bool $IsDeleted;

    public bool $IsStarred;

    public int $CampaignType;

    public int $ClickTracked;

    public string $CreatedAt;

    public string $CustomValue;

    public int $FirstMessageID;

    public string $FromEmail;

    public int $FromID;

    public string $FromName;

    public int $HasHtmlCount;

    public int $HasTxtCount;

    public int $ID;

    public int $ListID;

    public int $NewsLetterID;

    public int $OpenTracked;

    public int $SegmentationID;

    public string $SendEndAt;

    public string $SendStartAt;

    public float $SpamassScore;

    public int $Status;

    public string $Subject;

    public int $UnsubscribeTrackedCount;

    public int $WorkflowID;
}
