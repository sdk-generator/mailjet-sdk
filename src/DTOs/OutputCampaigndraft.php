<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class OutputCampaigndraft extends DTO
{
    public float $AXFraction;

    public string $AXFractionName;

    public stdClass $AXTesting;

    public int $Current;

    public string $EditMode;

    public bool $IsStarred;

    public bool $IsTextPartIncluded;

    public string $ReplyEmail;

    public string $SenderName;

    public int $TemplateID;

    public string $Title;

    public int $CampaignID;

    public int $ContactsListID;

    public string $CreatedAt;

    public string $DeliveredAt;

    public int $ID;

    public string $Locale;

    public string $ModifiedAt;

    public string $Preset;

    public int $SegmentationID;

    public string $Sender;

    public string $SenderEmail;

    public int $Status;

    public string $Subject;

    public string $Url;

    public bool $Used;
}
