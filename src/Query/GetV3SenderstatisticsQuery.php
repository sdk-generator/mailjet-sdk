<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetV3SenderstatisticsQuery extends QueryParams
{
    public string $Domain;

    public string $Email;

    public int $Sender;
}
