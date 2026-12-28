<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputMessagehistory extends DTO
{
    public string $Comment;

    public int $EventAt;

    public string $EventType;

    public string $State;

    public string $Useragent;

    public int $UseragentID;
}
