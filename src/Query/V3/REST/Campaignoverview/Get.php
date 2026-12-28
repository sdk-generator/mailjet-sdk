<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Campaignoverview;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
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
