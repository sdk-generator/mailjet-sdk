<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Statcounters;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $CounterResolution;

    #[Required]
    public string $CounterSource;

    #[Required]
    public string $CounterTiming;

    public string $FromTS;

    public int $SourceID;

    public string $ToTS;
}
