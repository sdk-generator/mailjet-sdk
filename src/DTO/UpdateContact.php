<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateContact extends DTO
{
    public bool $IsExcludedFromCampaigns;

    public string $Name;
}
