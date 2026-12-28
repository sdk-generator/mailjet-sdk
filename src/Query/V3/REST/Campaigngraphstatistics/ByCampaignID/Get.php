<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Campaigngraphstatistics\ByCampaignID;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $Click;

    public bool $Open;

    public string $Range;

    public bool $Spam;

    public bool $Unsub;
}
