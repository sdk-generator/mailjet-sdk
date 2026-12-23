<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputCampaigngraphstatistics extends DTO
{
    public int $Clickcount;

    public int $ID;

    public int $Opencount;

    public int $Spamcount;

    public int $Tick;

    public int $Unsubcount;
}
