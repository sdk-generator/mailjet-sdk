<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3ContactstatisticsQueryParams extends DTO
{
    public bool $Blocked;

    public bool $Bounced;

    public bool $Click;

    public bool $Deferred;

    public bool $Hardbounced;

    public string $LastActivityAt;

    public int $Limit;

    public string $MaxLastActivityAt;

    public string $MinLastActivityAt;

    public int $Offset;

    public bool $Open;

    public bool $Queued;

    public bool $Recalculate;

    public bool $Sent;

    public bool $Softbounced;

    public string $Sort;

    public bool $Spam;

    public bool $Unsubscribed;

    public bool $countOnly;
}
