<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Apikey;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $APIKey;

    public bool $IsActive;

    public bool $IsMaster;

    public string $Name;
}
