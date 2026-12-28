<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Statistics\LinkClick;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public int $CampaignID;
}
