<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Contactdata;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $Campaign;

    public string $ContactEmail;

    public int $ContactsList;

    public string $Fields;

    public string $LastActivityAt;
}
