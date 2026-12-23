<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \SDKRuntime\Models\DTO;

final class OutputLinkClick extends DTO
{
    public int $ClickedEventsCount;

    public int $ClickedMessagesCount;

    public int $PositionIndex;

    public string $URL;
}
