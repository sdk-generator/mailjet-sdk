<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputCampaignoverview extends DTO
{
    public int $ClickedCount;

    public int $DeliveredCount;

    public string $EditMode;

    public string $EditType;

    public int $ID;

    public string $IDType;

    public int $OpenedCount;

    public int $ProcessedCount;

    public int $SendTimeStart;

    public bool $Starred;

    public int $Status;

    public string $Subject;

    public string $Title;
}
