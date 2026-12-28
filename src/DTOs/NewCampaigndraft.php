<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewCampaigndraft extends DTO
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

    public string $ContactsListAlt;

    public int $ContactsListID;

    #[Required]
    public string $Locale;

    public string $SegmentationAlt;

    public int $SegmentationID;

    public string $Sender;

    public string $SenderEmail;

    #[Required]
    public string $Subject;
}
