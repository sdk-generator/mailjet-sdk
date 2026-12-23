<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewNewsletterSchedule extends DTO
{
    #[Required]
    public string $Date;
}
