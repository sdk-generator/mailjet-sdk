<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetV3CampaignoverviewIdPathParams extends DTO
{
    #[Required]
    public string $ID;

    public string $IDType;
}
