<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputClickstatistics extends DTO
{
    public string $ClickedAt;

    public int $ClickedDelay;

    public int $ContactID;

    public int $ID;

    public int $MessageID;

    public string $Url;

    public int $UserAgentID;
}
