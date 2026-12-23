<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class GetV3StatisticsRecipientEspQuery extends QueryParams
{
    #[Required]
    public int $CampaignID;

    public int $ESP_Name;
}
