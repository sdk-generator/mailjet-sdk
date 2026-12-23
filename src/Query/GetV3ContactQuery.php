<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetV3ContactQuery extends QueryParams
{
    public int $Campaign;

    public int $ContactsList;

    public bool $IsExcludedFromCampaigns;

    public string $LastActivityAt;
}
