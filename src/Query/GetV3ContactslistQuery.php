<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetV3ContactslistQuery extends QueryParams
{
    public string $Address;

    public int $ExcludeID;

    public bool $IsDeleted;

    public string $Name;
}
