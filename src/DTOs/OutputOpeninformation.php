<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputOpeninformation extends DTO
{
    public string $ArrivedAt;

    public int $CampaignID;

    public int $ContactID;

    public int $ID;

    public int $MessageID;

    public string $OpenedAt;

    public string $UserAgentFull;

    public int $UserAgentID;
}
