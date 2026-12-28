<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class OutputNewsletter extends DTO
{
    public float $AXFraction;

    public string $AXFractionName;

    public stdClass $AXTesting;

    public string $Callback;

    public string $EditMode;

    public string $EditType;

    public string $Footer;

    public string $FooterAddress;

    public int $FooterWYSIWYGType;

    public string $HeaderFilename;

    public string $HeaderLink;

    public string $HeaderText;

    public string $HeaderUrl;

    public string $Ip;

    public bool $IsStarred;

    public bool $IsTextPartIncluded;

    public string $Permalink;

    public string $PermalinkHost;

    public int $PermalinkWYSIWYGType;

    public int $PolitenessMode;

    public string $ReplyEmail;

    public string $SenderName;

    public int $Status;

    public int $TemplateID;

    public string $TestAddress;

    public string $Title;

    public string $Url;

    public int $CampaignID;

    public int $ContactsListID;

    public string $CreatedAt;

    public string $DeliveredAt;

    public int $ID;

    public bool $IsHandled;

    public string $Locale;

    public string $ModifiedAt;

    public int $SegmentationID;

    public string $Sender;

    public string $SenderEmail;

    public string $Subject;
}
