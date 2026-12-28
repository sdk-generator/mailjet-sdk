<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Statistics\RecipientEsp;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public int $CampaignID;

    public int $ESP_Name;
}
