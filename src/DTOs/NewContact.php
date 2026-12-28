<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewContact extends DTO
{
    public bool $IsExcludedFromCampaigns;

    public string $Name;

    #[Required]
    public string $Email;
}
