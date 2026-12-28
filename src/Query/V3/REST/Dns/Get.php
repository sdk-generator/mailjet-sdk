<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Dns;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $IsCheckInProgress;

    public bool $IsSenderIdentified;

    public bool $IsYahooFBL;

    public string $MaxLastCheckAt;

    public string $MinLastCheckAt;

    public string $SPFStatus;
}
