<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Senderstatistics;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $Domain;

    public string $Email;

    public int $Sender;
}
