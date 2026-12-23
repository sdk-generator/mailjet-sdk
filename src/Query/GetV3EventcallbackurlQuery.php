<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetV3EventcallbackurlQuery extends QueryParams
{
    public bool $Backup;

    public int $EventType;

    public string $Status;

    public int $Version;
}
