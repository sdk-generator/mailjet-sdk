<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Eventcallbackurl;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $Backup;

    public int $EventType;

    public string $Status;

    public int $Version;
}
