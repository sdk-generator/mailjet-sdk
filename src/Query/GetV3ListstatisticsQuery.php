<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetV3ListstatisticsQuery extends QueryParams
{
    public string $Address;

    public bool $CalcExcludedSubscriber;

    public int $ContactsListID;

    public int $ExcludeID;
}
