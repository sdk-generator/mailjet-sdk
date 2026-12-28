<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\User;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $IsActivated;

    public string $NewEmail;

    public string $UserName;
}
