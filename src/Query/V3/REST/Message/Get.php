<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Message;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $Campaign;

    public int $Contact;

    public string $CustomID;

    public int $Destination;

    public string $FromTS;

    public int $FromType;

    public int $MessageState;

    public int $MessageStatus;

    public int $PlanSubscription;

    public int $SenderID;

    public bool $ShowContactAlt;

    public bool $ShowCustomID;

    public bool $ShowSubject;

    public string $ToTS;
}
