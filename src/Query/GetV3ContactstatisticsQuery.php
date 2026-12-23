<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetV3ContactstatisticsQuery extends QueryParams
{
    public bool $Blocked;

    public bool $Bounced;

    public bool $Click;

    public bool $Deferred;

    public bool $Hardbounced;

    public string $LastActivityAt;

    public string $MaxLastActivityAt;

    public string $MinLastActivityAt;

    public bool $Open;

    public bool $Queued;

    public bool $Recalculate;

    public bool $Sent;

    public bool $Softbounced;

    public bool $Spam;

    public bool $Unsubscribed;
}
