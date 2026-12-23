<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetV3CampaignoverviewQuery extends QueryParams
{
    public bool $All;

    public bool $Archived;

    public bool $Drafts;

    public int $ID;

    public string $IDType;

    public bool $Programmed;

    public bool $Sent;

    public bool $Starred;

    public string $Subject;
}
