<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class GetV3CampaigngraphstatisticsQuery extends QueryParams
{
    public bool $Click;

    #[Required]
    public string $IDS;

    public bool $Open;

    public string $Range;

    public bool $Spam;

    public bool $Unsub;
}
