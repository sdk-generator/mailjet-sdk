<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetV3CampaigngraphstatisticsIdQuery extends QueryParams
{
    public bool $Click;

    public bool $Open;

    public string $Range;

    public bool $Spam;

    public bool $Unsub;
}
