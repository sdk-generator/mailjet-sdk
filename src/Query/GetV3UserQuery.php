<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetV3UserQuery extends QueryParams
{
    public bool $IsActivated;

    public string $NewEmail;

    public string $UserName;
}
