<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Contactslist;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $Address;

    public int $ExcludeID;

    public bool $IsDeleted;

    public string $Name;
}
