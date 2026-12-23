<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class OutputMessageinformation extends DTO
{
    public int $CampaignID;

    public int $ClickTrackedCount;

    public int $ContactID;

    public string $CreatedAt;

    public int $ID;

    public int $MessageSize;

    public int $OpenTrackedCount;

    public int $QueuedCount;

    public string $SendEndAt;

    public int $SentCount;

    public stdClass $SpamAssassinRules;

    public float $SpamAssassinScore;
}
