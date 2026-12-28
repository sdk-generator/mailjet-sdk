<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputToplinkclicked extends DTO
{
    public int $ClickedCount;

    public int $LinkId;

    public string $Url;
}
