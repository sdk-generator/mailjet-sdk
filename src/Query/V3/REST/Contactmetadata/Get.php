<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Contactmetadata;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $DataType;

    public string $Namespace;
}
