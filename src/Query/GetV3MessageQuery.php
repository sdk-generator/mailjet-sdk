<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetV3MessageQuery extends QueryParams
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
