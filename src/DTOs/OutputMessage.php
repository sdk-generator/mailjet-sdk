<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputMessage extends DTO
{
    public string $ArrivedAt;

    public int $AttachmentCount;

    public int $AttemptCount;

    public int $CampaignID;

    public string $ContactAlt;

    public int $ContactID;

    public float $Delay;

    public int $DestinationID;

    public int $FilterTime;

    public int $ID;

    public bool $IsClickTracked;

    public bool $IsHTMLPartIncluded;

    public bool $IsOpenTracked;

    public bool $IsTextPartIncluded;

    public bool $IsUnsubTracked;

    public int $MessageSize;

    public int $SenderID;

    public string $SpamassRules;

    public float $SpamassassinScore;

    public int $StateID;

    public bool $StatePermanent;

    public string $Status;

    public string $Subject;

    public string $UUID;
}
