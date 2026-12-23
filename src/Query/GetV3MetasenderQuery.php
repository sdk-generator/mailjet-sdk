<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetV3MetasenderQuery extends QueryParams
{
    public int $DNS;
}
