<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Contactfilter;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $ShowDeleted;

    public string $Status;
}
