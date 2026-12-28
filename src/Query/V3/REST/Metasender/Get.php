<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Metasender;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $DNS;
}
