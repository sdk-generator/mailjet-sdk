<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3MessageQueryParams extends DTO
{
    public int $Campaign;

    public int $Contact;

    public string $CustomID;

    public int $Destination;

    public string $FromTS;

    public int $FromType;

    public int $Limit;

    public int $MessageState;

    public int $MessageStatus;

    public int $Offset;

    public int $PlanSubscription;

    public int $SenderID;

    public bool $ShowContactAlt;

    public bool $ShowCustomID;

    public bool $ShowSubject;

    public string $Sort;

    public string $ToTS;

    public bool $countOnly;
}
