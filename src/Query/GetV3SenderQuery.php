<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetV3SenderQuery extends QueryParams
{
    public int $DnsID;

    public string $Domain;

    public string $Email;

    public bool $IsDomainSender;

    public string $LocalPart;

    public bool $ShowDeleted;

    public string $Status;
}
