<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewCampaigndraftSchedule extends DTO
{
    #[Required]
    public string $Date;
}
