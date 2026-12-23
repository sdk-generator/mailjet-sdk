<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetV3DnsQuery extends QueryParams
{
    public bool $IsCheckInProgress;

    public bool $IsSenderIdentified;

    public bool $IsYahooFBL;

    public string $MaxLastCheckAt;

    public string $MinLastCheckAt;

    public string $SPFStatus;
}
