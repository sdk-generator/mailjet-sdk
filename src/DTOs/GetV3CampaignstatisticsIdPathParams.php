<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetV3CampaignstatisticsIdPathParams extends DTO
{
    public string $CustomCampaign;

    #[Required]
    public int $campaign_ID;
}
