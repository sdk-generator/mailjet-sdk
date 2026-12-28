<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Listrecipient;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $Active;

    public bool $Blocked;

    public int $Contact;

    public string $ContactEmail;

    public int $ContactsList;

    public bool $IgnoreDeleted;

    public bool $IsExcludedFromCampaigns;

    public string $LastActivityAt;

    public string $ListName;

    public bool $Opened;

    public bool $Unsub;
}
