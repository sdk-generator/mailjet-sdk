<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetV3ApikeyQuery extends QueryParams
{
    public string $APIKey;

    public bool $IsActive;

    public bool $IsMaster;

    public string $Name;
}
