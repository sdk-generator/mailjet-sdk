<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class BaseCampaigndraft extends DTO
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
}
