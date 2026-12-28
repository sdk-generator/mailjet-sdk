<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputBouncestatistics extends DTO
{
    public string $BouncedAt;

    public int $CampaignID;

    public int $ContactID;

    public int $ID;

    public bool $IsBlocked;

    public bool $IsStatePermanent;

    public int $StateID;
}
