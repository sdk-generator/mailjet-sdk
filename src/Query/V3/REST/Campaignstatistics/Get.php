<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Campaignstatistics;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $AXTesting;

    public bool $Blocked;

    public bool $Bounced;

    public bool $Click;

    public int $ContactsList;

    public bool $Deferred;

    public string $FromTS;

    public int $FromType;

    public bool $GroupAX;

    public bool $Hardbounced;

    public bool $IsDeleted;

    public bool $IsStarred;

    public string $LastActivityAt;

    public string $MaxLastActivityAt;

    public string $MinLastActivityAt;

    public int $NewsLetter;

    public bool $Open;

    public bool $Queued;

    public int $Segmentation;

    public int $Sender;

    public bool $Sent;

    public bool $ShowExtraData;

    public bool $Softbounced;

    public bool $Spam;

    public string $Subject;

    public string $ToTS;

    public bool $Unsubscribed;

    public int $WorkflowID;
}
