<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetV3ContactmetadataQuery extends QueryParams
{
    public string $DataType;

    public string $Namespace;
}
