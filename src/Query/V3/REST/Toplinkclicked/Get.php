<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Toplinkclicked;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $ActualClicks;

    public int $CampaignID;

    public int $Contact;

    public int $ContactsList;

    public string $CustomCampaign;

    public string $From;

    public string $FromDomain;

    public int $FromID;

    public string $FromTS;

    public int $FromType;

    public bool $IsDeleted;

    public bool $IsNewsletterTool;

    public bool $IsStarred;

    public int $Message;

    public string $Period;

    public string $ToTS;
}
