<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetV3CampaigngraphstatisticsIdPathParams extends DTO
{
    #[Required]
    public int $campaign_ID;
}
