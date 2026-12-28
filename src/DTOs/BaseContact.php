<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class BaseContact extends DTO
{
    public bool $IsExcludedFromCampaigns;

    public string $Name;
}
