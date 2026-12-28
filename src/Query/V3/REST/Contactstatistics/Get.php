<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Contactstatistics;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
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
