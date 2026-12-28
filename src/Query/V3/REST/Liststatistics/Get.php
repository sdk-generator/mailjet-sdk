<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Liststatistics;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $Address;

    public bool $CalcExcludedSubscriber;

    public int $ContactsListID;

    public int $ExcludeID;
}
