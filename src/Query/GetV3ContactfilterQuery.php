<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetV3ContactfilterQuery extends QueryParams
{
    public bool $ShowDeleted;

    public string $Status;
}
