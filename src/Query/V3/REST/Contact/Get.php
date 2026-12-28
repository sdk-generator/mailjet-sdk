<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Contact;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $Campaign;

    public int $ContactsList;

    public bool $IsExcludedFromCampaigns;

    public string $LastActivityAt;
}
