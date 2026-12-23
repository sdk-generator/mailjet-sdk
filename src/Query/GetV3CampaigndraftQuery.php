<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetV3CampaigndraftQuery extends QueryParams
{
    public int $AXTesting;

    public int $Campaign;

    public int $ContactsList;

    public string $DeliveredAt;

    public string $EditMode;

    public bool $IsArchived;

    public bool $IsCampaign;

    public bool $IsDeleted;

    public bool $IsHandled;

    public bool $IsStarred;

    public bool $Modified;

    public int $NewsLetterTemplate;

    public int $Segmentation;

    public int $Status;

    public string $Subject;

    public int $Template;
}
